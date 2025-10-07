wp.hooks.addFilter(
    'blocks.registerBlockType',
    'custom/paragraph-placeholder',
    function(settings, name) {
        if (name !== 'core/paragraph') {
            return settings;
        }

        return Object.assign({}, settings, {
            attributes: Object.assign({}, settings.attributes, {
                placeholder: {
                    type: 'string',
                    default: 'Add Description'
                }
            })
        });
    }
);
