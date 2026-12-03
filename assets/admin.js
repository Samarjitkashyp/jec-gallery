/**
 * JEC Gallery Admin Script
 * Handles settings page shortcode copy and wp.media multi-image meta box.
 */
(function ($) {
	'use strict';

	var i18n = window.jecGalleryAdmin || {};

	$(function () {
		// Settings page: copy shortcode buttons.
		$('.jec-copy-shortcode').on('click', function () {
			var $btn = $(this);
			var text = $btn.attr('data-copy');
			if (navigator.clipboard && text) {
				navigator.clipboard.writeText(text).then(function () {
					var orig = $btn.text();
					$btn.text(i18n.copiedText || 'Copied!');
					setTimeout(function () {
						$btn.text(orig);
					}, 1500);
				});
			}
		});

		// Post editor meta box.
		var $metabox = $('[data-jec-gallery-metabox]');
		if (!$metabox.length) {
			return;
		}

		var $input = $('#jec_gallery_images');
		var $preview = $('#jec-gallery-preview');
		var $clearBtn = $metabox.find('.jec-gallery-clear-btn');
		var $emptyMsg = $metabox.find('.jec-gallery-empty-msg');
		var mediaFrame = null;

		function syncIds() {
			var ids = [];
			$preview.find('.jec-gallery-admin-item').each(function () {
				var id = $(this).attr('data-id');
				if (id) {
					ids.push(id);
				}
			});
			$input.val(ids.join(','));

			if (ids.length > 0) {
				$clearBtn.show();
				$emptyMsg.hide();
			} else {
				$clearBtn.hide();
				$emptyMsg.show();
			}
		}

		function buildItemNode(id, thumbUrl) {
			var $item = $('<div>', { 'class': 'jec-gallery-admin-item', 'data-id': id });
			var $img = $('<img>', { src: thumbUrl, alt: '' });
			var $controls = $('<div>', { 'class': 'jec-gallery-admin-controls' });

			var moveLeftLabel = i18n.moveLeft || 'Move Left';
			var moveRightLabel = i18n.moveRight || 'Move Right';
			var removeLabel = i18n.remove || 'Remove';

			$controls.append(
				$('<button>', {
					type: 'button',
					'class': 'jec-gallery-move-left',
					title: moveLeftLabel,
					'aria-label': moveLeftLabel,
					html: '&larr;'
				}),
				$('<button>', {
					type: 'button',
					'class': 'jec-gallery-move-right',
					title: moveRightLabel,
					'aria-label': moveRightLabel,
					html: '&rarr;'
				}),
				$('<button>', {
					type: 'button',
					'class': 'jec-gallery-remove',
					title: removeLabel,
					'aria-label': removeLabel,
					html: '&times;'
				})
			);

			$item.append($img, $controls);
			return $item;
		}

		$metabox.on('click', '.jec-gallery-add-btn', function (e) {
			e.preventDefault();

			if (mediaFrame) {
				mediaFrame.open();
				return;
			}

			mediaFrame = wp.media({
				title: i18n.mediaTitle || 'Select Gallery Images',
				button: { text: i18n.mediaButton || 'Add to Gallery' },
				multiple: true,
				library: { type: 'image' }
			});

			mediaFrame.on('select', function () {
				var selection = mediaFrame.state().get('selection');
				var existing = $input.val() ? $input.val().split(',') : [];

				selection.each(function (attachment) {
					var data = attachment.toJSON();
					var idStr = String(data.id);
					if (existing.indexOf(idStr) !== -1) {
						return;
					}
					var thumbUrl = (data.sizes && data.sizes.thumbnail) ? data.sizes.thumbnail.url : data.url;
					$preview.append(buildItemNode(idStr, thumbUrl));
					existing.push(idStr);
				});

				syncIds();
			});

			mediaFrame.open();
		});

		$metabox.on('click', '.jec-gallery-clear-btn', function (e) {
			e.preventDefault();
			$preview.empty();
			syncIds();
		});

		$preview.on('click', '.jec-gallery-remove', function (e) {
			e.preventDefault();
			$(this).closest('.jec-gallery-admin-item').remove();
			syncIds();
		});

		$preview.on('click', '.jec-gallery-move-left', function (e) {
			e.preventDefault();
			var $item = $(this).closest('.jec-gallery-admin-item');
			var $prev = $item.prev('.jec-gallery-admin-item');
			if ($prev.length) {
				$item.insertBefore($prev);
				syncIds();
			}
		});

		$preview.on('click', '.jec-gallery-move-right', function (e) {
			e.preventDefault();
			var $item = $(this).closest('.jec-gallery-admin-item');
			var $next = $item.next('.jec-gallery-admin-item');
			if ($next.length) {
				$item.insertAfter($next);
				syncIds();
			}
		});
	});
})(jQuery);
