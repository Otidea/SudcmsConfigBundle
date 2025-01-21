import {
	ckeditorConfigRegistry,
	ckeditorPluginRegistry,
	fieldRegistry,
	listAdapterRegistry
} from 'sulu-admin-bundle/containers';
import Indent from '@ckeditor/ckeditor5-indent/src/indent';
import ImageCardAdapter from './adapters/ImageCardAdapter';
import WebsiteSettingsBlocksColorsPicker from "./fields/WebsiteSettingsBlocksColorsPicker";
import WebsiteSettingsColorsPicker from "./fields/WebsiteSettingsColorsPicker";
import WebsiteSettingsButtonsStylesPicker from "./fields/WebsiteSettingsButtonsStylesPicker";

listAdapterRegistry.add('image_card_adapter', ImageCardAdapter);
fieldRegistry.add('color_picker_field', WebsiteSettingsBlocksColorsPicker);
fieldRegistry.add('website_settings_blocks_colors_picker', WebsiteSettingsBlocksColorsPicker);
fieldRegistry.add('website_settings_colors_picker', WebsiteSettingsColorsPicker);
fieldRegistry.add('website_settings_buttons_styles_picker', WebsiteSettingsButtonsStylesPicker);

ckeditorPluginRegistry.add(Indent);
ckeditorConfigRegistry.add((config) => ({
	toolbar: [
		...config.toolbar,
		'indent',
	],
}));
