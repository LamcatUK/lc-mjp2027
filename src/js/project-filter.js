/**
 * Project Index work-type filter. Hides grid items whose data-work-type
 * doesn't include the chosen slug; honours a ?work_type=slug query param on load.
 */
export function initProjectFilter() {
	document.querySelectorAll('[data-project-index]').forEach((root) => {
		const select = root.querySelector('[data-project-filter]');
		if (!select) return;
		const items = Array.from(root.querySelectorAll('[data-work-type]'));

		const apply = (value) => {
			items.forEach((item) => {
				const types = (item.dataset.workType || '').split(' ');
				item.hidden = !!value && !types.includes(value);
			});
		};

		select.addEventListener('change', () => apply(select.value));

		const initial = new URLSearchParams(window.location.search).get('work_type') || '';
		if (initial && Array.from(select.options).some((o) => o.value === initial)) {
			select.value = initial;
			apply(initial);
		}
	});
}
