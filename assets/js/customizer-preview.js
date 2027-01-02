/**
 * Live WordPress Customizer Preview for Cyber Theme.
 */
(function (api) {
	if (!api) return;

	var root = document.documentElement;
	var colorBindings = {
		primary_color: '--wp--preset--color--primary',
		secondary_color: '--wp--preset--color--secondary',
		accent_color: '--wp--preset--color--accent',
		surface_color: '--wp--preset--color--surface',
		text_color: '--wp--preset--color--ink'
	};

	Object.keys(colorBindings).forEach(function (key) {
		api('cyber_theme_options[' + key + ']', function (value) {
			value.bind(function (to) {
				if (to) {
					root.style.setProperty(colorBindings[key], to);
				}
			});
		});
	});

	api('cyber_theme_options[container_width]', function (value) {
		value.bind(function (to) {
			if (to) {
				root.style.setProperty('--wp--style--global--content-size', to + 'px');
			}
		});
	});

	api('cyber_theme_options[wide_width]', function (value) {
		value.bind(function (to) {
			if (to) {
				root.style.setProperty('--wp--style--global--wide-size', to + 'px');
			}
		});
	});

	api('cyber_theme_options[base_font_size]', function (value) {
		value.bind(function (to) {
			if (to) {
				document.body.style.fontSize = to + 'px';
			}
		});
	});

	api('cyber_theme_options[footer_copyright]', function (value) {
		value.bind(function (to) {
			var el = document.querySelector('.cyber-footer-copyright');
			if (el && typeof to === 'string') {
				el.textContent = to
					.replace(/\{year\}/g, String(new Date().getFullYear()))
					.replace(/\{site\}/g, document.title.split('–')[0].trim());
			}
		});
	});

	api('cyber_theme_options[sticky_header]', function (value) {
		value.bind(function (to) {
			document.querySelectorAll('.cyber-site-header').forEach(function (hdr) {
				hdr.style.position = to ? 'sticky' : 'relative';
			});
		});
	});

	api('cyber_theme_options[glass_header]', function (value) {
		value.bind(function (to) {
			document.querySelectorAll('.cyber-site-header').forEach(function (hdr) {
				hdr.style.backdropFilter = to ? 'blur(12px)' : 'none';
				hdr.style.webkitBackdropFilter = to ? 'blur(12px)' : 'none';
			});
		});
	});

	api('cyber_theme_options[blog_columns]', function (value) {
		value.bind(function (to) {
			var cols = parseInt(to, 10) || 3;
			document.querySelectorAll('.wp-block-post-template.is-layout-grid').forEach(function (grid) {
				grid.style.gridTemplateColumns = 'repeat(' + cols + ', minmax(0, 1fr))';
			});
		});
	});
})(window.wp && window.wp.customize);
