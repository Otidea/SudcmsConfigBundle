import React from 'react';
import ColorPickerField from './components/ColorPickerField';
import {ResourceRequester} from 'sulu-admin-bundle/services';

class WebsiteSettingsBlocksColorsPicker extends React.Component {
	fetchColors() {
		return ResourceRequester.get('website_settings_blocks_colors', {
			limit: 300,
			isActive: true
		}).then(data => data._embedded.website_settings_blocks_colors);
	}

	getColorValue(item) {
		console.log(item);
		return [item.backgroundColor, item.backgroundParagraphColor, item.titleColor, item.paragraphColor];
	}

	render() {
		return (
			<ColorPickerField
				{...this.props}
				fetchColors={this.fetchColors}
				getColorValue={this.getColorValue}
				type="block-color"
			/>
		);
	}
}

export default WebsiteSettingsBlocksColorsPicker;
