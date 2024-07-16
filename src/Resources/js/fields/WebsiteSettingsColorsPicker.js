
import React from 'react';
import ColorPickerField from './components/ColorPickerField';
import { ResourceRequester } from 'sulu-admin-bundle/services';

class WebsiteSettingsColorsPicker extends React.Component {
    fetchColors() {
        return ResourceRequester.get('website_settings_colors', {
            limit: 300,
        }).then(data => data._embedded.website_settings_colors);
    }

    getColorValue(item) {
        return [item.hexadecimalColor];
    }

    render() {
        return (
            <ColorPickerField
                {...this.props}
                fetchColors={this.fetchColors}
                getColorValue={this.getColorValue}
            />
        );
    }
}

export default WebsiteSettingsColorsPicker;
