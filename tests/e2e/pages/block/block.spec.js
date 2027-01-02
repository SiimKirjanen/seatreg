const { test, expect } = require('@playwright/test');
const { BlockEditorPage } = require('./block-editor-page');
const { SettingsPage } = require('../settings/settings-page');
const { uniqueRegistrationName } = require('../../utils/registrations');

const SEAT_COUNT = 2;

test.describe('SeatReg block', () => {
	test('previews the chosen registration and embeds it in the published post', async ({ page }) => {
		const code = await new SettingsPage(page).openForNewRegistrationWithSeats(
			uniqueRegistrationName('Block'),
			SEAT_COUNT
		);
		const editor = new BlockEditorPage(page);

		await editor.openNewPost(uniqueRegistrationName('Block post'));
		await editor.insertRegistrationBlock();
		await editor.registrationSelect.selectOption(code);

		await expect(editor.preview.locator('#boxes .box')).toHaveCount(SEAT_COUNT);

		await page.goto(await editor.publish());

		await expect(
			page.frameLocator('.wp-block-seatreg-registration iframe').locator('#boxes .box')
		).toHaveCount(SEAT_COUNT);
	});
});
