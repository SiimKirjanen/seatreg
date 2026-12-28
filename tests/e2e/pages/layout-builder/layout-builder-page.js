const path = require('path');
const { readFile } = require('fs/promises');
const { expect } = require('@playwright/test');
const { TIMEOUTS } = require('../../utils/timeouts');
const { clickUntil, expectModalShown, expectModalHidden } = require('../../utils/interactions');
const { seatPositions } = require('../../utils/seats');
const { HomePage } = require('../home/home-page');
const { RegistrationPage } = require('../registration/registration-page');

/**
 * Page object for the layout builder, which is not a screen of its own but a
 * popup on Home opened by a registration's Layout button.
 *
 * Its dialogs are opened with .modal('toggle'), so a second click closes the one
 * that just opened and nothing here clicks a trigger twice. alertify renders
 * every confirm into the same node, so the delete room and unsaved changes
 * prompts share their selectors and are told apart by their message.
 */
class LayoutBuilderPage {
	constructor(page) {
		this.page = page;
		this.homePage = new HomePage(page);
	}

	/* Builder shell */

	get popup() {
		return this.page.locator('.seatreg-builder-popup');
	}

	get registrationName() {
		return this.page.locator('.reg-title-name');
	}

	get closeButton() {
		return this.page.locator('.builder-popup-close');
	}

	get roomName() {
		return this.page.locator('.room-title-name');
	}

	/* Room strip */

	get addRoomButton() {
		return this.page.locator('#new-room-create');
	}

	get deleteRoomButton() {
		return this.page.locator('#current-room-delete');
	}

	get changeRoomNameLink() {
		return this.page.locator('.change-room-name');
	}

	get changeRoomDescriptionLink() {
		return this.page.locator('.change-room-description');
	}

	get roomSelections() {
		return this.page.locator('#room-selection-wrapper .room-selection');
	}

	roomSelection(name) {
		return this.roomSelections.filter({
			has: this.page.locator('.room-title', { hasText: name }),
		});
	}

	/** The builder moves this id, not a class. */
	get activeRoomSelection() {
		return this.page.locator('#room-selection-wrapper #active-room');
	}

	/**
	 * The builder only renders the arrows a room can use, so the first room has no
	 * left arrow and the last has no right one.
	 *
	 * @param {string} direction 'left' or 'right'
	 */
	reorderArrow(name, direction) {
		return this.roomSelection(name).locator(`.room-reorder[data-direction="${direction}"]`);
	}

	/* A registration without a layout gets an empty first room, and the builder
	   opens the room name dialog on top of itself to have it named. */

	get roomNameDialog() {
		return this.page.locator('#room-name-dialog');
	}

	get roomNameInput() {
		return this.page.locator('#room-name-dialog-input');
	}

	get roomNameOkButton() {
		return this.page.locator('#room-dialog-ok');
	}

	get roomNameError() {
		return this.roomNameDialog.locator('.room-name-error');
	}

	/* Room description dialog */

	get roomDescriptionDialog() {
		return this.page.locator('#room-description-dialog');
	}

	get roomDescriptionInput() {
		return this.page.locator('#room-description-input');
	}

	get roomDescriptionSaveButton() {
		return this.page.locator('#room-description-save');
	}

	get roomDescriptionError() {
		return this.roomDescriptionDialog.locator('.room-description-error');
	}

	/* Build area */

	get selectTool() {
		return this.page.locator('.mouse-action-boxes .action1');
	}

	get lassoTool() {
		return this.page.locator('.mouse-action-boxes .action4');
	}

	get seatTool() {
		return this.page.locator('.mouse-action-boxes .action2');
	}

	get customBoxTool() {
		return this.page.locator('.mouse-action-boxes .action5');
	}

	get textTool() {
		return this.page.locator('.mouse-action-boxes .action9');
	}

	get buildArea() {
		return this.page.locator('.build-area-wrapper');
	}

	get gridBoxes() {
		return this.page.locator('.build-area .skeleton-box');
	}

	get seats() {
		return this.page.locator('.build-area .drag-box');
	}

	/**
	 * By the number it was created with. Renumbering only rewrites the caption, so
	 * this stays the seat's identity; seatNumbers() says what they are called now.
	 */
	seat(number) {
		return this.page.locator(`.build-area .drag-box[data-seatnr="${number}"]`);
	}

	get seatNumbers() {
		return this.seats.locator('.seat-number');
	}

	get selectedSeats() {
		return this.page.locator('.build-area .drag-box.active-box');
	}

	get textBoxes() {
		return this.page.locator('.build-area .text-box');
	}

	get customBoxes() {
		return this.page.locator('.build-area .drag-box:not(.can-register):not(.text-box)');
	}

	/** In the order the seats were placed. */
	async seatPositions() {
		return seatPositions(this.seats);
	}

	/* Rotate dialog. It turns whatever is selected at the moment a button is clicked. */

	get rotateDialogButton() {
		return this.page.locator('.rotate-option');
	}

	get rotateDialog() {
		return this.page.locator('#rotate-dialog');
	}

	get rotateDegreesInput() {
		return this.page.locator('#rotate-degrees');
	}

	/** @param {string} direction clockwise or counterclockwise */
	rotateButton(direction) {
		return this.rotateDialog.locator(`[data-rotation="${direction}"]`);
	}

	get boxTurnDegreesInput() {
		return this.page.locator('#box-turn-degrees');
	}

	/** @param {string} direction clockwise or counterclockwise */
	boxTurnButton(direction) {
		return this.rotateDialog.locator(`[data-box-rotation="${direction}"]`);
	}

	get spacingPercentInput() {
		return this.page.locator('#spacing-percent');
	}

	/** @param {string} direction closer or apart */
	spacingButton(direction) {
		return this.rotateDialog.locator(`[data-spacing="${direction}"]`);
	}

	/* Seat numbering dialog. It reads the selection once, when it opens, and
	   rebinds its buttons to exactly those seats. */

	get numberingButton() {
		return this.page.locator('.numbering-option');
	}

	get numberingDialog() {
		return this.page.locator('#seat-numbering-dialog');
	}

	get numberingControls() {
		return this.page.locator('#seat-numbering-wrap');
	}

	get noSeatsSelectedAlert() {
		return this.page.locator('#seat-nr-change-no-selection');
	}

	get seatPrefixInput() {
		return this.page.locator('#seat-prefix');
	}

	get setSeatPrefixButton() {
		return this.page.locator('#set-seat-prefix');
	}

	get seatReorderInput() {
		return this.page.locator('#seat-reorder');
	}

	get seatReorderDirectionSelect() {
		return this.page.locator('#seat-reorder-direction');
	}

	get reorderSeatsButton() {
		return this.page.locator('#reorder-seats');
	}

	/* Colour dialog. Its picker is vanilla-picker, whose editor field is the only
	   part worth driving - the hue and saturation strips are drag targets where
	   the colour you get depends on where in a gradient the cursor lands. */

	get colorButton() {
		return this.page.locator('.palette-call');
	}

	get colorDialog() {
		return this.page.locator('#color-dialog');
	}

	get colorEditorInput() {
		return this.colorDialog.locator('.picker_editor input');
	}

	get colorOkButton() {
		return this.colorDialog.locator('.picker_done button');
	}

	/* Background image dialog. Uploading an image and putting it on a room are two
	   steps: an upload is kept for the whole registration and can be added to, and
	   taken off, any of its rooms. */

	get backgroundImageButton() {
		return this.page.locator('.background-image');
	}

	get backgroundImageDialog() {
		return this.page.locator('#background-image-modal');
	}

	get imageFileInput() {
		return this.page.locator('#img-upload');
	}

	get uploadImageButton() {
		return this.page.locator('#file-sub');
	}

	/** By the file name the plugin stored it under. */
	uploadedImage(fileName) {
		return this.page
			.locator('#uploaded-images .uploaded-image-box')
			.filter({ has: this.page.locator(`.add-img-room[data-img="${fileName}"]`) });
	}

	get currentRoomImage() {
		return this.page.locator('#activ-room-img-wrap .cur-img-wrap');
	}

	get roomBackgroundImage() {
		return this.page.locator('.build-area img.room-image');
	}

	/* Scoped to the side bar: the builder also puts a bubble-text class on the
	   boxes that have hover text. */

	get hoverTextButton() {
		return this.page.locator('.build-area-side .bubble-text');
	}

	get hoverTextDialog() {
		return this.page.locator('#hover-dialog');
	}

	get hoverTextInput() {
		return this.page.locator('#box-hover-text');
	}

	get hoverTextSubmitButton() {
		return this.page.locator('#box-hover-submit');
	}

	/* Seat lock dialog. Like the numbering one it reads the selection when it
	   opens, and renders a row per selected seat. */

	get lockButton() {
		return this.page.locator('.lock-option');
	}

	get lockDialog() {
		return this.page.locator('#lock-seat-dialog');
	}

	/** Exact, so seat 1 does not also match seat 11. */
	lockRow(seatNumber) {
		return this.page
			.locator('#selected-seats-for-locking .lock-item')
			.filter({ has: this.page.getByText(String(seatNumber), { exact: true }) });
	}

	get applyLocksButton() {
		return this.page.locator('#set-seat-locks');
	}

	/* Seat status colors dialog. It belongs to the registration rather than to a
	   selection, and every change is applied as it is made. */

	get seatColorsButton() {
		return this.page.locator('.seat-colors-option');
	}

	get seatColorsDialog() {
		return this.page.locator('#seat-colors-dialog');
	}

	/**
	 * @param {Object<string, string>} colors Hex color keyed by pending, approved,
	 * selected or locked
	 */
	async setSeatStatusColors(colors) {
		await this.seatColorsButton.click();
		await expectModalShown(this.seatColorsDialog);

		for (const [status, color] of Object.entries(colors)) {
			await this.seatColorsDialog.locator(`.seat-color-toggle[data-status="${status}"]`).check();
			await this.seatColorsDialog.locator(`.seat-color-input[data-status="${status}"]`).fill(color);
		}

		await this.seatColorsDialog.locator('.modal-footer button[data-dismiss="modal"]').click();
		await expectModalHidden(this.seatColorsDialog);
	}

	/* Price dialog. Like the lock one it reads the selection when it opens.

	   builder_content.php renders it twice - once by requiring seat-price-modal.php
	   and once inline - so two elements answer to #price-dialog. The tool button
	   opens the first, which is what everything here is scoped to. */

	get priceButton() {
		return this.page.locator('.price-option');
	}

	get priceDialog() {
		return this.page.locator('#price-dialog').first();
	}

	get priceForAllInput() {
		return this.priceDialog.locator('#price-for-all-selected');
	}

	get fillPricesButton() {
		return this.priceDialog.locator('#fill-price-for-all-selected');
	}

	get setPricesButton() {
		return this.priceDialog.locator('#set-prices');
	}

	/** Exact, so seat 1 does not also match seat 11. */
	priceRow(seatNumber) {
		return this.priceDialog
			.locator('.price-item')
			.filter({ has: this.page.getByText(`NR: ${seatNumber}`, { exact: true }) });
	}

	/** One input per price the seat is offered under. */
	priceInputs(seatNumber) {
		return this.priceRow(seatNumber).locator('.price-input');
	}

	async openPriceDialog() {
		await this.priceButton.click();
		await expectModalShown(this.priceDialog);
	}

	/** Fill-all is only offered for a selection of more than one seat. */
	async setSeatPrices(price) {
		await this.openPriceDialog();

		const rows = await this.priceDialog.locator('.price-item').count();

		if (rows > 1) {
			await this.priceForAllInput.fill(String(price));
			await this.fillPricesButton.click();
		} else {
			await this.priceDialog.locator('.price-input').fill(String(price));
		}

		await this.setPricesButton.click();
		await expectModalHidden(this.priceDialog);
	}

	/**
	 * Offer a seat under more than one price. Every option has to be described or
	 * the dialog turns the whole seat down.
	 *
	 * @param {Array<{price: number, description: string}>} options
	 */
	async setSeatPriceOptions(seatNumber, options) {
		await this.openPriceDialog();

		const row = this.priceRow(seatNumber);

		for (let i = 1; i < options.length; i += 1) {
			await row.locator('.add-price').click();
		}

		await expect(this.priceInputs(seatNumber)).toHaveCount(options.length);

		for (const [i, option] of options.entries()) {
			const wrap = row.locator('.input-wrap').nth(i);

			await wrap.locator('.price-input').fill(String(option.price));
			await wrap.locator('.text-input').fill(option.description);
		}

		await this.setPricesButton.click();
		await expectModalHidden(this.priceDialog);
	}

	/* Legend dialog */

	get legendButton() {
		return this.page.locator('.legend-option');
	}

	get legendDialog() {
		return this.page.locator('#legend-dialog');
	}

	get newLegendButton() {
		return this.page.locator('#legend-new');
	}

	get legendNameInput() {
		return this.page.locator('#legend-name');
	}

	get legendFormSubmit() {
		return this.page.locator('#legend-form-submit');
	}

	legendRow(legendName) {
		return this.legendDialog.locator('.legend-row', {
			has: this.page.locator('.legend-row__name').getByText(legendName, { exact: true }),
		});
	}

	/* Controls */

	get saveButton() {
		return this.page.locator('#update-data');
	}

	get saveButtonText() {
		return this.saveButton.locator('.save-text');
	}

	get viewRegistrationLink() {
		return this.page.locator('#registration-link');
	}

	/* alertify reuses one node for both of the builder's confirm prompts, so these
	   are named after the widget and not after either prompt. */

	get confirmDialog() {
		return this.page.locator('#alertify.alertify-confirm');
	}

	get confirmMessage() {
		return this.confirmDialog.locator('.alertify-message');
	}

	get confirmOkButton() {
		return this.page.locator('#alertify-ok');
	}

	get confirmCancelButton() {
		return this.page.locator('#alertify-cancel');
	}

	/* Actions */

	/** @return {Promise<string>} The registration's code */
	async openForNewRegistration(name) {
		await this.homePage.goto();

		const code = await this.homePage.createRegistration(name);
		await this.open(code);

		return code;
	}

	/**
	 * The button is on the registration's Home card, so the caller has to be on
	 * Home already. The layout is fetched over AJAX before the popup is shown, and
	 * the longer reaction window covers that so a slow response does not look like
	 * an ignored click. Safe to retry: the handler disables the button in flight.
	 */
	async open(code) {
		await this.openRaw(code);

		/* A registration with no layout yet is asked how it wants to start. Every
		   test that is not about that dialog wants the empty layout it used to get. */
		if (await this.startDialog.isVisible()) {
			await this.startFromScratch();
		}
	}

	/**
	 * Open the builder and leave whatever it puts up alone - the start dialog for a
	 * registration with no layout, the loaded rooms for one that has a saved one.
	 * Settling on one of those is what says the layout finished loading.
	 */
	async openRaw(code) {
		await clickUntil(this.homePage.layoutButton(code), this.popup, {
			reaction: TIMEOUTS.DEFAULT,
		});

		/* Only one of these ever arrives, so the other is left to time out quietly. */
		await Promise.race([
			this.startDialog.waitFor({ state: 'visible', timeout: TIMEOUTS.NAVIGATION }).catch(() => {}),
			this.roomSelections
				.first()
				.waitFor({ state: 'visible', timeout: TIMEOUTS.NAVIGATION })
				.catch(() => {}),
		]);
	}

	/* Start dialog, shown only while the registration has no saved layout */

	get startDialog() {
		return this.page.locator('#layout-start-dialog');
	}

	/** @param {string} choice 'scratch', 'registration' or 'file' */
	startChoice(choice) {
		return this.startDialog.locator(`.layout-start__choice[data-choice="${choice}"]`);
	}

	get startDialogSource() {
		return this.page.locator('#layout-start-source');
	}

	get startDialogFileInput() {
		return this.page.locator('#layout-start-file');
	}

	get startDialogMessage() {
		return this.startDialog.locator('.layout-start__message');
	}

	get startDialogLoadButton() {
		return this.startDialog.locator('.layout-start__load');
	}

	/** The room name dialog takes over from here, so its backdrop stays up. */
	async startFromScratch() {
		await this.startChoice('scratch').click();
		await expect(this.startDialog).toBeHidden();
		await this.waitForRoomNameDialog();
	}

	async copyLayoutFrom(sourceCode) {
		await this.startChoice('registration').click();
		await this.startDialogSource.selectOption(sourceCode);
		await this.startDialogLoadButton.click();
		await expectModalHidden(this.startDialog);
	}

	/* Export */

	get exportButton() {
		return this.page.locator('#export-layout');
	}

	/**
	 * Download the layout as it was last saved.
	 *
	 * @param {boolean} options.discardingUnsavedChanges Answer the confirm the
	 * builder puts up when there are changes the file will not hold.
	 * @return {Promise<{contents: object, path: string}>} The parsed file and where
	 * Playwright put it, so a test can hand the same artifact to importLayoutFile().
	 */
	async exportLayout({ discardingUnsavedChanges = false } = {}) {
		const started = this.page.waitForEvent('download', { timeout: TIMEOUTS.NAVIGATION });

		await this.exportButton.click();

		if (discardingUnsavedChanges) {
			await expect(this.confirmDialog).toBeVisible();
			await this.confirmOkButton.click();
		}

		const download = await started;
		const filePath = await download.path();

		return { contents: JSON.parse(await readFile(filePath, 'utf8')), path: filePath };
	}

	/** A refused file leaves the dialog on its file step, ready for another try. */
	async importLayoutFile(filePath) {
		if (await this.startChoice('file').isVisible()) {
			await this.startChoice('file').click();
		}

		await this.startDialogFileInput.setInputFiles(filePath);
		await this.startDialogLoadButton.click();
	}

	async nameFirstRoom(roomName) {
		await this.waitForRoomNameDialog();
		await this.submitRoomName(roomName);

		await expectModalHidden(this.roomNameDialog);
		await expect(this.roomName).toHaveText(roomName);
	}

	async dismissRoomNameDialog() {
		await this.waitForRoomNameDialog();
		await this.roomNameDialog.locator('.modal-footer button[data-dismiss="modal"]').click();
		await expectModalHidden(this.roomNameDialog);
	}

	/** The builder opens this itself, right after the layout finishes loading. */
	async waitForRoomNameDialog() {
		await expect(this.roomNameDialog).toBeVisible({ timeout: TIMEOUTS.NAVIGATION });
		await expectModalShown(this.roomNameDialog);
	}

	/** The builder names it "<n> <the registration's word for a room>" and opens the name dialog straight away. */
	async addRoom(roomName) {
		await this.addRoomButton.click();
		await this.waitForRoomNameDialog();
		await this.submitRoomName(roomName);

		await expectModalHidden(this.roomNameDialog);
		await expect(this.activeRoomSelection).toHaveText(roomName);
		await expect(this.roomName).toHaveText(roomName);
	}

	/** Kept apart from renameCurrentRoom() so a spec can submit a name it rejects. */
	async openRoomNameDialog() {
		await this.changeRoomNameLink.click();
		await this.waitForRoomNameDialog();
	}

	async submitRoomName(roomName) {
		await this.roomNameInput.fill(roomName);
		await this.roomNameOkButton.click();
	}

	async renameCurrentRoom(roomName) {
		await this.openRoomNameDialog();
		await this.submitRoomName(roomName);

		await expectModalHidden(this.roomNameDialog);
		await expect(this.roomName).toHaveText(roomName);
	}

	async openRoomDescriptionDialog() {
		await this.changeRoomDescriptionLink.click();
		await expect(this.roomDescriptionDialog).toBeVisible();
		await expectModalShown(this.roomDescriptionDialog);
	}

	async submitRoomDescription(description) {
		await this.roomDescriptionInput.fill(description);
		await this.roomDescriptionSaveButton.click();
	}

	/**
	 * @param {boolean} options.confirm Whether to go through with the delete
	 * @return {Promise<string>} The confirm prompt's message
	 */
	async deleteCurrentRoom({ confirm }) {
		await this.deleteRoomButton.click();
		await expect(this.confirmDialog).toBeVisible();

		const message = await this.confirmMessage.innerText();

		await (confirm ? this.confirmOkButton : this.confirmCancelButton).click();
		await expect(this.confirmDialog).toBeHidden();

		return message;
	}

	/** Deferred behind a 300ms timeout and a loading overlay, so the title is the signal. */
	async selectRoom(roomName) {
		await this.roomSelection(roomName).locator('.room-title').click();
		await expect(this.roomName).toHaveText(roomName, { timeout: TIMEOUTS.NAVIGATION });
	}

	/** In the order the strip shows them. */
	async roomNames() {
		return this.roomSelections.locator('.room-title').allInnerTexts();
	}

	/**
	 * The builder creates a seat on mousedown over a grid box and leaves the new
	 * seat sitting on top of it, so each grid box is only ever used once - the ones
	 * the room already covered are skipped, letting a test place seats in rounds.
	 */
	async placeSeats(count) {
		await this.seatTool.click();

		const placed = await this.seats.count();

		for (let i = 0; i < count; i++) {
			await this.gridBoxes.nth(placed + i).click();
		}

		await expect(this.seats).toHaveCount(placed + count);
	}

	/** Drags the browser's own resize handle, which has no element to locate. */
	async resizeBuildArea(deltaX, deltaY) {
		const { x, y, width, height } = await this.buildArea.boundingBox();
		const handleX = x + width - 6;
		const handleY = y + height - 6;

		await this.page.mouse.move(handleX, handleY);
		await this.page.mouse.down();
		await this.page.mouse.move(handleX + deltaX, handleY + deltaY, { steps: 5 });
		await this.page.mouse.up();
	}

	/**
	 * The builder puts the text into the layout on keyup, so it has to be typed
	 * key by key - a filled value never reaches the model. Blurring is part of
	 * placing it: a text box that loses focus while still empty deletes itself.
	 *
	 * @param {number} options.at Grid box to place it over
	 */
	async addText(text, { at = 0 } = {}) {
		await this.textTool.click();
		await this.gridBoxes.nth(at).click();

		const input = this.textBoxes.last().locator('.text-box-input');
		await expect(input).toBeFocused();

		await input.pressSequentially(text);
		await input.blur();
	}

	/** @param {number} options.at Grid box to place it over */
	async addCustomBox({ at = 0 } = {}) {
		const placed = await this.customBoxes.count();

		await this.customBoxTool.click();
		await this.gridBoxes.nth(at).click();

		await expect(this.customBoxes).toHaveCount(placed + 1);
	}

	/** @param {number} index In the order the custom boxes were placed */
	async selectCustomBox(index = 0) {
		const box = this.customBoxes.nth(index);

		await this.selectTool.click();
		await box.click();
		await expect(box).toHaveClass(/active-box/);
	}

	async selectSeat(number) {
		await this.selectTool.click();
		await this.seat(number).click();
		await expect(this.seat(number)).toHaveClass(/active-box/);
	}

	/**
	 * The only way to select more than one seat: the select tool empties the
	 * selection before adding the seat the click landed on. The drag starts just
	 * off the first seat's corner because the lasso has to begin on bare grid, and
	 * ends past the last seat's opposite corner so both are enclosed.
	 */
	async lassoSelectSeats(first, last) {
		await this.lassoTool.click();

		const start = await this.seat(first).boundingBox();
		const end = await this.seat(last).boundingBox();
		const margin = 5;

		await this.page.mouse.move(start.x - margin, start.y - margin);
		await this.page.mouse.down();
		await this.page.mouse.move(end.x + end.width + margin, end.y + end.height + margin, {
			steps: 10,
		});
		await this.page.mouse.up();

		await expect(this.selectedSeats).toHaveCount(last - first + 1);
	}

	async rotateSelection(degrees, direction) {
		await this.inRotateDialog(async () => {
			await this.rotateDegreesInput.fill(String(degrees));
			await this.rotateButton(direction).click();
		});
	}

	async turnSelectedBoxes(degrees, direction) {
		await this.inRotateDialog(async () => {
			await this.boxTurnDegreesInput.fill(String(degrees));
			await this.boxTurnButton(direction).click();
		});
	}

	async changeSelectionSpacing(percent, direction) {
		await this.inRotateDialog(async () => {
			await this.spacingPercentInput.fill(String(percent));
			await this.spacingButton(direction).click();
		});
	}

	async inRotateDialog(action) {
		await this.rotateDialogButton.click();
		await expectModalShown(this.rotateDialog);
		await action();
		await this.rotateDialog.locator('.modal-footer button[data-dismiss="modal"]').click();
		await expectModalHidden(this.rotateDialog);
	}

	async openSeatNumberingDialog() {
		await this.numberingButton.click();
		await expectModalShown(this.numberingDialog);
	}

	async closeSeatNumberingDialog() {
		await this.numberingDialog.locator('.modal-footer button[data-dismiss="modal"]').click();
		await expectModalHidden(this.numberingDialog);
	}

	/** The dialog binds to the seats selected when it opened, so select first. */
	async setSeatPrefix(prefix) {
		await this.openSeatNumberingDialog();
		await this.seatPrefixInput.fill(prefix);
		await this.setSeatPrefixButton.click();
		await this.closeSeatNumberingDialog();
	}

	/**
	 * Same precondition as setSeatPrefix().
	 *
	 * @param {string} options.direction leftToRight or rightToLeft
	 */
	async reorderSeatsFrom(start, { direction = 'leftToRight' } = {}) {
		await this.openSeatNumberingDialog();
		await this.seatReorderInput.fill(String(start));
		await this.seatReorderDirectionSelect.selectOption(direction);
		await this.reorderSeatsButton.click();
		await this.closeSeatNumberingDialog();
	}

	async openBackgroundImageDialog() {
		await this.backgroundImageButton.click();
		await expectModalShown(this.backgroundImageDialog);
	}

	async closeBackgroundImageDialog() {
		await this.backgroundImageDialog
			.locator('.modal-footer button[data-dismiss="modal"]')
			.click();
		await expectModalHidden(this.backgroundImageDialog);
	}

	/**
	 * The upload is a real multipart post, so its entry turning up in the dialog
	 * is what says it finished. The file keeps its name - the plugin stores it
	 * under that and rejects anything outside [0-9a-zA-Z-._].
	 *
	 * @return {Promise<string>} The name the image was stored under
	 */
	async setRoomBackgroundImage(filePath) {
		const fileName = path.basename(filePath);

		await this.openBackgroundImageDialog();

		await this.imageFileInput.setInputFiles(filePath);
		await this.uploadImageButton.click();

		const uploaded = this.uploadedImage(fileName);
		await expect(uploaded).toBeVisible({ timeout: TIMEOUTS.NAVIGATION });

		await uploaded.locator('.add-img-room').click();
		await expect(this.currentRoomImage).toBeVisible();

		await this.closeBackgroundImageDialog();

		return fileName;
	}

	/** The upload itself stays, which is what tells this apart from removing it. */
	async removeRoomBackgroundImage() {
		await this.openBackgroundImageDialog();

		await this.currentRoomImage.locator('#rem-room-img').click();
		await expect(this.currentRoomImage).toHaveCount(0);

		await this.closeBackgroundImageDialog();
	}

	/**
	 * Both the button that opens the dialog and the one that submits it check the
	 * selection first, so nothing happens until a seat is selected. Line breaks
	 * survive as ^ in the saved layout and become breaks again on the registration.
	 */
	async setHoverText(text) {
		await this.hoverTextButton.click();
		await expectModalShown(this.hoverTextDialog);

		await this.hoverTextInput.fill(text);
		await this.hoverTextSubmitButton.click();

		await expectModalHidden(this.hoverTextDialog);
	}

	/**
	 * The colour is typed into the picker's editor field, which commits it on
	 * input, and Ok hands it to the builder. Under the select tool only the first
	 * selected seat is coloured.
	 */
	async setSeatColor(color) {
		await this.colorButton.click();
		await expectModalShown(this.colorDialog);

		await this.colorEditorInput.fill(color);
		await this.colorOkButton.click();

		await expectModalHidden(this.colorDialog);
	}

	/**
	 * Locks and passwords are set per seat on the same rows and applied by the
	 * same button, so they are done in one trip. The seats have to be selected
	 * first, and only selected seats get a row.
	 *
	 * @param {number[]} options.lock     Seat numbers to lock
	 * @param {Object}   options.password Password keyed by seat number
	 */
	async applySeatLocks({ lock = [], password = {} } = {}) {
		await this.lockButton.click();
		await expectModalShown(this.lockDialog);

		for (const seatNumber of lock) {
			await this.lockRow(seatNumber).locator('input[type="checkbox"]').check();
		}

		for (const [seatNumber, value] of Object.entries(password)) {
			await this.lockRow(seatNumber).locator('input[type="text"]').fill(value);
		}

		await this.applyLocksButton.click();

		await this.lockDialog.locator('.modal-footer button[data-dismiss="modal"]').click();
		await expectModalHidden(this.lockDialog);
	}

	/**
	 * The dialog reads the selection when it opens, so a seat has to be selected
	 * first.
	 *
	 * @param {string} legendName Must be unique for the registration
	 */
	async createAndApplyLegend(legendName) {
		await this.legendButton.click();
		await expectModalShown(this.legendDialog);

		await this.newLegendButton.click();
		await this.legendNameInput.fill(legendName);
		await this.legendFormSubmit.click();
		await this.legendRow(legendName).locator('.legend-row__apply').click();

		await this.legendDialog.locator('.modal-footer button[data-dismiss="modal"]').click();
		await expectModalHidden(this.legendDialog);
	}

	/**
	 * The request finishing is not enough: the builder clears its unsaved changes
	 * flag in the success callback, and that flag is what decides whether View
	 * registration opens. The callback also puts the button caption back, so the
	 * caption returning is the signal that it ran.
	 */
	async save() {
		const idleCaption = await this.saveButtonText.innerText();
		const saved = this.page.waitForResponse(
			(response) =>
				response.url().includes('admin-ajax.php') &&
				(response.request().postData() ?? '').includes('seatreg_update_layout'),
			{ timeout: TIMEOUTS.NAVIGATION }
		);

		await this.saveButton.click();
		await saved;

		await expect(this.saveButtonText).toHaveText(idleCaption);
	}

	/**
	 * Must follow save(): with unsaved changes the link cancels its own navigation
	 * and asks about them instead, so no tab would ever arrive.
	 *
	 * @return {Promise<RegistrationPage>} The registration in its own tab
	 */
	async openRegistration() {
		const popup = this.page.waitForEvent('popup', { timeout: TIMEOUTS.NAVIGATION });

		await this.viewRegistrationLink.click();

		const registrationTab = await popup;
		await registrationTab.waitForLoadState('domcontentloaded');

		return new RegistrationPage(registrationTab);
	}

	/**
	 * The builder marks itself as having unsaved changes as soon as it loads a
	 * registration, so closing asks for confirmation unless save() cleared that
	 * first. Discards whatever is pending.
	 */
	async close() {
		await this.closeButton.click();

		if (await this.confirmDialog.isVisible()) {
			await this.confirmOkButton.click();
		}

		await expect(this.popup).toBeHidden();
	}
}

module.exports = { LayoutBuilderPage };
