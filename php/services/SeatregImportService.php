<?php

class SeatregImportService {
    private $seatregCode;
    private $registrationData;
    private $roomData;
    private $existingBookings;
    private $roomNouns;
    private $seatNouns;
    private $failedImports = array();
    private $successfulImports = array();
    private $importCount = 0;
    private $newBookingCodes = array();

    public function __construct($code) {
        $this->seatregCode = $code;
        $this->registrationData = SeatregRegistrationRepository::getRegistrationByCode($this->seatregCode);
        $this->roomData = SeatregLayoutService::getRoomDataFromLayout($this->registrationData->registration_layout);
        $this->existingBookings = SeatregBookingRepository::getAllConfirmedAndApprovedBookingsByRegistrationCode($this->seatregCode);
        $options = SeatregOptionsRepository::getOptionsByRegistrationCode($this->seatregCode);
        $this->roomNouns = SeatregTerminologyService::getRoomNouns($options);
        $this->seatNouns = SeatregTerminologyService::getSeatNouns($options);
    }

    private function validateData($bookingData) {
        $validation = (object) [
            'is_valid' => true,
            'messages' => array()
        ];
        
        $roomName = SeatregRegistrationService::getRoomNameFromLayout($this->roomData, $bookingData->room_uuid);

        if($roomName == null) {
            $validation->is_valid = false;
            $validation->messages[] = 'Invalid room UUID';

            return $validation;
        }

        $emailErrors = SeatregDataValidation::importedBookingEmailErrors($bookingData->email, $bookingData->booker_email);
        if( $emailErrors ) {
            $validation->is_valid = false;
            $validation->messages = array_merge($validation->messages, $emailErrors);
        }

        $seatAndRoomValidation = SeatregLayoutService::validateRoomAndSeatId($this->roomData, $roomName, $bookingData->seat_id, $bookingData->seat_nr, $this->roomNouns, $this->seatNouns);
        if( !$seatAndRoomValidation->valid ) {
            $validation->is_valid = false;
            $validation->messages[] = $seatAndRoomValidation->errorText;
        }

        $seatBookedValidation = SeatregBookingService::checkIfSeatAlreadyBooked($bookingData->seat_id, $bookingData->seat_nr, $this->existingBookings);
        if( !$seatBookedValidation->is_valid ) {
            $validation->is_valid = false;
            $validation->messages = array_merge($validation->messages, $seatBookedValidation->messages);
        }

        return $validation;
    }

    private function insertData($bookingData) {
        $newCodes = $this->getNewBookingCodes($bookingData->booking_id);

        return seatreg_add_booking(
            sanitize_text_field($bookingData->first_name),
            sanitize_text_field($bookingData->last_name),
            $bookingData->email,
            json_decode($bookingData->custom_field_data),
            $bookingData->seat_nr,
            $bookingData->seat_id,
            $bookingData->room_uuid,
            $this->seatregCode,
            $bookingData->status,
            $newCodes->bookingId,
            $newCodes->confCode,
            null,
            $bookingData->multi_price_selection,
            $bookingData->booker_email
        );
    }

    // The same file can be imported to several registrations, so its booking IDs are not reused.
    private function getNewBookingCodes($fileBookingId) {
        if( !isset($this->newBookingCodes[$fileBookingId]) ) {
            $this->newBookingCodes[$fileBookingId] = (object) [
                'bookingId' => SeatregRandomGenerator::generateRandom(),
                'confCode' => SeatregRandomGenerator::generateRandom(),
            ];
        }

        return $this->newBookingCodes[$fileBookingId];
    }

    public function importBookings($importedBookingsData) {
        $importedBookings = json_decode(stripslashes($importedBookingsData));
        $this->importCount = count($importedBookings);

        foreach( $importedBookings as $importedBooking ) {
            try {
                $validation = $this->validateData($importedBooking);

                if( $validation->is_valid ) {
                    $inserted = $this->insertData($importedBooking);

                    if( $inserted ) {
                        $this->existingBookings[] = $importedBooking;
                        $this->successfulImports[] = (object)['bookingData' => $importedBooking, 'is_valid' => true, 'messages' => []]; 
                    }else {
                        $this->failedImports[] = (object)['bookingData' => $importedBooking, 'is_valid' => false, 'messages' => ['Failed to insert booking']]; 
                    }
                }else {
                    $this->failedImports[] = (object)['bookingData' => $importedBooking, 'is_valid' => false, 'messages' => $validation->messages]; 
                }
            }catch(Exception $e) {
                $this->failedImports[] = $importedBooking;
            }
        }

        $importFullySUccess = $this->importCount === count($this->successfulImports);

        return (object) [
            'success' => $importFullySUccess,
            'successfulImports' => $this->successfulImports,
            'failedImports' => $this->failedImports
        ];

    }
}