import {
	ckeditorConfigRegistry,
	ckeditorPluginRegistry,
	fieldRegistry,
	listAdapterRegistry
} from 'sulu-admin-bundle/containers';
import SourceEditing from '@ckeditor/ckeditor5-source-editing/src/sourceediting';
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
ckeditorPluginRegistry.add(SourceEditing);
ckeditorConfigRegistry.add((config) => ({
	toolbar: [
		...config.toolbar,
		'indent',
		'paragraph', 'heading1', 'heading2', 'heading3',
		'|', 'sourceEditing'
	],
	heading: {
		options: [
			{model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph'},
			{
				model: 'heading1',
				view: {
					name: 'span',
					classes: 'p-heading-1'
				},
				title: 'Heading 1',
				class: 'ck-heading_heading1'
			},
			{
				model: 'heading2',
				view: {
					name: 'span',
					classes: 'p-heading-2'
				},
				title: 'Heading 2',
				class: 'ck-heading_heading2'
			},
			{
				model: 'heading3',
				view: {
					name: 'span',
					classes: 'p-heading-3'
				},
				title: 'Heading 3',
				class: 'ck-heading_heading3'
			}
		]
	}
}));
