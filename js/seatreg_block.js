(function(wp, settings) {
	const el = wp.element.createElement;
	const { useState, useEffect } = wp.element;
	const { useBlockProps, InspectorControls } = wp.blockEditor;
	const { PanelBody, Placeholder, SelectControl, Spinner, TextControl } = wp.components;
	const { decodeEntities } = wp.htmlEntities;
	const strings = settings.strings;

	const logoSquares = [[9, 2], [16, 2], [2, 9], [9, 9], [16, 9], [2, 16], [9, 16]];
	const logo = el('svg', { viewBox: '0 0 24 24', width: 24, height: 24 },
		logoSquares.map(function([x, y]) {
			return el('rect', { key: x + '-' + y, x: x, y: y, width: 6, height: 6, fill: '#61b329' });
		})
	);

	const sizing = { __next40pxDefaultSize: true, __nextHasNoMarginBottom: true };

	function toPositiveInteger(value) {
		const number = parseInt(value, 10);

		return number > 0 ? number : undefined;
	}

	function useRooms(code) {
		const [result, setResult] = useState(null);

		useEffect(function() {
			let isCurrent = true;

			setResult(null);

			if(code) {
				wp.apiFetch({ path: '/seatreg/v1/block/rooms/' + encodeURIComponent(code) })
					.then(function(response) {
						if(isCurrent) {
							setResult(response);
						}
					})
					.catch(function() {
						if(isCurrent) {
							setResult({ rooms: [] });
						}
					});
			}

			return function() {
				isCurrent = false;
			};
		}, [code]);

		return result;
	}

	function registrationSelect(code, onChange) {
		const options = settings.registrations.map(function(registration) {
			return { value: registration.code, label: decodeEntities(registration.name) };
		});

		return el(SelectControl, {
			...sizing,
			label: strings.registration,
			value: code,
			options: [{ value: '', label: strings.selectRegistration }, ...options],
			onChange: onChange
		});
	}

	function roomSelect(roomsResult, selectedRoom, onChange) {
		const options = roomsResult.rooms.map(function(room) {
			return { value: room.uuid, label: decodeEntities(room.name) };
		});

		return el(SelectControl, {
			...sizing,
			label: roomsResult.label,
			help: strings.roomHelp,
			value: selectedRoom ? selectedRoom.uuid : '',
			options: [{ value: '', label: strings.defaultRoom }, ...options],
			onChange: onChange
		});
	}

	function pixelsControl(label, value, onChange, help) {
		return el(TextControl, {
			...sizing,
			type: 'number',
			min: 1,
			label: label,
			help: help,
			value: value === undefined ? '' : value,
			onChange: function(newValue) {
				onChange(toPositiveInteger(newValue));
			}
		});
	}

	function preview(attributes, selectedRoom) {
		const query = { seatreg: 'registration', c: attributes.code, page_id: settings.pageId };

		if(selectedRoom) {
			query.room_uuid = selectedRoom.uuid;
		}

		return el('iframe', {
			src: wp.url.addQueryArgs(settings.registrationUrl, query),
			title: strings.previewTitle,
			tabIndex: -1,
			style: {
				width: '100%',
				height: (attributes.height || settings.defaultHeight) + 'px',
				pointerEvents: 'none'
			}
		});
	}

	function Edit(props) {
		const { attributes, setAttributes } = props;
		const { code, roomUuid } = attributes;
		const roomsResult = useRooms(code);

		const registrationExists = settings.registrations.some(function(registration) {
			return registration.code === code;
		});
		const selectedRoom = roomsResult && roomsResult.rooms.find(function(room) {
			return room.uuid === roomUuid;
		});

		function selectRegistration(newCode) {
			setAttributes({ code: newCode, roomUuid: '' });
		}

		function placeholder(instructions, control) {
			return el(Placeholder, { icon: logo, label: strings.title, instructions: instructions }, control);
		}

		function content() {
			if(!settings.registrations.length) {
				return placeholder(strings.noRegistrations);
			}

			if(!registrationExists) {
				return placeholder(
					code ? strings.registrationMissing : strings.instructions,
					registrationSelect('', selectRegistration)
				);
			}

			if(roomUuid && !roomsResult) {
				return el(Spinner);
			}

			return preview(attributes, selectedRoom);
		}

		return el('div', useBlockProps(),
			registrationExists && el(InspectorControls, null,
				el(PanelBody, { title: strings.settings },
					registrationSelect(code, selectRegistration),
					roomsResult && roomsResult.rooms.length > 0 && roomSelect(roomsResult, selectedRoom, function(newRoomUuid) {
						setAttributes({ roomUuid: newRoomUuid });
					}),
					pixelsControl(strings.height, attributes.height, function(height) {
						setAttributes({ height: height });
					}),
					pixelsControl(strings.mobileHeight, attributes.mobileHeight, function(mobileHeight) {
						setAttributes({ mobileHeight: mobileHeight });
					}, strings.mobileHeightHelp),
					attributes.mobileHeight && pixelsControl(strings.mobileMaxWidth, attributes.mobileMaxWidth, function(mobileMaxWidth) {
						setAttributes({ mobileMaxWidth: mobileMaxWidth });
					}, strings.mobileMaxWidthHelp)
				)
			),
			content()
		);
	}

	wp.blocks.registerBlockType(settings.blockName, {
		icon: logo,
		edit: Edit,
		save: function() {
			return null;
		}
	});
})(window.wp, window.seatregBlock);
