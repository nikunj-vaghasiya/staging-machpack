var config = {
	config: {
        mixins: {
            'mage/collapsible': {
                'js/mage/collapsible-mixin': true
            }
        }
    },
	paths: {
		'lazysizes': 'js/lazysizes',
		'homepage-custom': 'js/homepage-custom'
	},
	shim: {
		'lazysizes':{
            deps: ['jquery']
        },
        'homepage-custom':{
            deps: ['jquery']
        }
	},
};
