import {fieldRegistry, listAdapterRegistry} from 'sulu-admin-bundle/containers';
import ImageCardAdapter from './adapters/ImageCardAdapter';
import WebsiteSettingsBlocksColorsPicker from "./fields/WebsiteSettingsBlocksColorsPicker";
import WebsiteSettingsColorsPicker from "./fields/WebsiteSettingsColorsPicker";

listAdapterRegistry.add('image_card_adapter', ImageCardAdapter);
fieldRegistry.add('color_picker_field', WebsiteSettingsBlocksColorsPicker);
fieldRegistry.add('website_settings_blocks_colors_picker', WebsiteSettingsBlocksColorsPicker);
fieldRegistry.add('website_settings_colors_picker', WebsiteSettingsColorsPicker);
