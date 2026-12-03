(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var galleries = document.querySelectorAll('[data-jec-gallery]');
		if (!galleries.length) {
			return;
		}

		var overlay = document.createElement('div');
		overlay.className = 'jec-lightbox-overlay';
		overlay.setAttribute('role', 'dialog');
		overlay.setAttribute('aria-modal', 'true');
		overlay.innerHTML =
			'<button type="button" class="jec-lightbox-close" aria-label="Close">&times;</button>' +
			'<button type="button" class="jec-lightbox-prev" aria-label="Previous">&#8249;</button>' +
			'<button type="button" class="jec-lightbox-next" aria-label="Next">&#8250;</button>' +
			'<div class="jec-lightbox-content">' +
				'<img src="" alt="" />' +
				'<div class="jec-lightbox-meta">' +
					'<div class="jec-lightbox-caption"></div>' +
					'<div class="jec-lightbox-counter"></div>' +
				'</div>' +
			'</div>';
		document.body.appendChild(overlay);

		var imgEl = overlay.querySelector('img');
		var captionEl = overlay.querySelector('.jec-lightbox-caption');
		var counterEl = overlay.querySelector('.jec-lightbox-counter');
		var closeBtn = overlay.querySelector('.jec-lightbox-close');
		var prevBtn = overlay.querySelector('.jec-lightbox-prev');
		var nextBtn = overlay.querySelector('.jec-lightbox-next');

		var activeItems = [];
		var activeIndex = 0;

		function renderSlide() {
			if (!activeItems.length) {
				return;
			}
			var current = activeItems[activeIndex];
			var thumbImg = current.querySelector('img');

			imgEl.src = current.getAttribute('href');
			imgEl.alt = thumbImg ? (thumbImg.getAttribute('alt') || '') : '';
			captionEl.textContent = current.getAttribute('data-caption') || '';
			counterEl.textContent = (activeIndex + 1) + ' / ' + activeItems.length;

			var showNav = activeItems.length > 1;
			prevBtn.hidden = !showNav;
			nextBtn.hidden = !showNav;
		}

		function openModal(items, index) {
			activeItems = items;
			activeIndex = index;
			renderSlide();
			overlay.classList.add('is-open');
			document.body.style.overflow = 'hidden';
		}

		function closeModal() {
			overlay.classList.remove('is-open');
			document.body.style.overflow = '';
			imgEl.src = '';
			captionEl.textContent = '';
			counterEl.textContent = '';
			activeItems = [];
			activeIndex = 0;
		}

		function showPrev() {
			if (activeItems.length <= 1) {
				return;
			}
			activeIndex = (activeIndex - 1 + activeItems.length) % activeItems.length;
			renderSlide();
		}

		function showNext() {
			if (activeItems.length <= 1) {
				return;
			}
			activeIndex = (activeIndex + 1) % activeItems.length;
			renderSlide();
		}

		// Scope click handling strictly to each individual gallery container.
		galleries.forEach(function (gallery) {
			var items = Array.prototype.slice.call(
				gallery.querySelectorAll('[data-jec-lightbox-item]')
			);

			items.forEach(function (link, idx) {
				link.addEventListener('click', function (e) {
					e.preventDefault();
					openModal(items, idx);
				});
			});
		});

		prevBtn.addEventListener('click', showPrev);
		nextBtn.addEventListener('click', showNext);
		closeBtn.addEventListener('click', closeModal);

		overlay.addEventListener('click', function (e) {
			if (e.target === overlay) {
				closeModal();
			}
		});

		document.addEventListener('keydown', function (e) {
			if (!overlay.classList.contains('is-open')) {
				return;
			}
			if (e.key === 'Escape') {
				closeModal();
			} else if (e.key === 'ArrowLeft') {
				showPrev();
			} else if (e.key === 'ArrowRight') {
				showNext();
			}
		});
	});
})();
