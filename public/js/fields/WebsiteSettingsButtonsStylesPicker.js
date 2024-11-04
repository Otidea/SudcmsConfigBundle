import React from 'react';
import ColorPickerField from './components/ColorPickerField';
import {ResourceRequester} from 'sulu-admin-bundle/services';

class WebsiteSettingsButtonsStylesPicker extends React.Component {
	fetchColors() {
		return ResourceRequester.get('website_settings_buttons_styles', {
			limit: 300,
		}).then(data => data._embedded.website_settings_buttons_styles);
	}

	getColorValue(item) {
		return [item.backgroundColor];
	}

	render() {
		return (
			<ColorPickerField
				{...this.props}
				fetchColors={this.fetchColors}
				getColorValue={this.getColorValue}
				type="button-style"
			/>
		);
	}
}

export default WebsiteSettingsButtonsStylesPicker;
