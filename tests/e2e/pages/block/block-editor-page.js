const { expect } = require('@playwright/test');
const { TIMEOUTS } = require('../../utils/timeouts');

const BLOCK_NAME = 'seatreg/registration';

class BlockEditorPage {
	constructor(page) {
		this.page = page;
		this.canvas = page.frameLocator('iframe[name="editor-canvas"]');
		this.registrationSelect = this.canvas.getByLabel('Registration', { exact: true });
		this.preview = this.canvas.frameLocator('iframe[title="Registration preview"]');
	}

	async openNewPost(title) {
		await this.page.goto('/wp-admin/post-new.php');

		await this.page.waitForFunction(
			() => window.wp?.data?.select('core/editor')?.getCurrentPostId(),
			null,
			{ timeout: TIMEOUTS.NAVIGATION }
		);

		await this.page.evaluate((postTitle) => {
			window.wp.data.dispatch('core/preferences').set('core/edit-post', 'welcomeGuide', false);
			window.wp.data.dispatch('core/editor').editPost({ title: postTitle });
		}, title);
	}

	async insertRegistrationBlock() {
		await this.page.evaluate((name) => {
			const block = window.wp.blocks.createBlock(name);

			window.wp.data.dispatch('core/block-editor').insertBlock(block);
		}, BLOCK_NAME);

		await expect(this.registrationSelect).toBeVisible();
	}

	/** @return {Promise<string>} The address of the published post */
	publish() {
		return this.page.evaluate(async () => {
			const editor = window.wp.data.dispatch('core/editor');

			editor.editPost({ status: 'publish' });
			await editor.savePost();

			return window.wp.data.select('core/editor').getPermalink();
		});
	}
}

module.exports = { BlockEditorPage };
