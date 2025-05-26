import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	static targets = ['dropdown', 'searchBox', 'optionItem', 'stateItem'];
	static values = {
		selected: Array
	}

	connect() {
		this.selectedCategories = [];

		if (this.hasSelectedValue) {
			// On s'assure que c’est un tableau d’objets { id, name }
			if (Array.isArray(this.selectedValue)) {
				this.selectedCategories = this.selectedValue.map(obj => ({
					id: String(obj.id),
					name: obj.name
				}));
			}
			this.updateSearchBoxDisplay();
		}

		this.outsideClickListener = this.handleOutsideClick.bind(this);
		document.addEventListener('click', this.outsideClickListener);
	}

	disconnect() {
		document.removeEventListener('click', this.outsideClickListener);
	}

	openDropdown() {
		this.dropdownTarget.classList.remove('hidden');
	}

	closeDropdown() {
		this.dropdownTarget.classList.add('hidden');
	}

	handleOutsideClick(event) {
		if (
			!this.element.contains(event.target)
		) {
			this.closeDropdown();
		}
	}

	filter() {
		const searchValue = this.searchBoxTarget.value.toLowerCase();
		const dropdown = this.dropdownTarget;
		const optionItems = this.optionItemTargets; // les pays et états

		let hasVisibleItem = false;

		optionItems.forEach(option => {
			const name = option.textContent.toLowerCase();
			const hasChildren = option.querySelector('ul');

			let matches = name.includes(searchValue);
			let childMatches = false;

			if (hasChildren) {
				const children = option.querySelectorAll('.state-item');
				children.forEach(child => {
					const childName = child.textContent.toLowerCase();
					const match = childName.includes(searchValue);
					child.classList.toggle('hidden', !match);
					if (match) childMatches = true;
				});
			}

			const shouldShow = matches || childMatches;
			option.classList.toggle('hidden', !shouldShow);

			if (shouldShow) {
				hasVisibleItem = true;
				// Si matche mais a des enfants, on montre aussi ses enfants
				if (matches && hasChildren) {
					const children = option.querySelectorAll('.state-item');
					children.forEach(child => child.classList.remove('hidden'));
				}
			}
		});

		dropdown.classList.toggle('hidden', !hasVisibleItem && searchValue === '');
	}

	selectItem(event) {
		const selectedText = event.currentTarget.textContent.trim();
		const selectedId = event.currentTarget.dataset.id;

		const svg = event.currentTarget.querySelector('svg');

		const alreadyExists = this.selectedCategories.some(item => item.id === selectedId);
		if (!alreadyExists) {
			this.selectedCategories.push({id: selectedId, name: selectedText});
			if (svg) svg.classList.remove('hidden');
		} else {
			this.selectedCategories = this.selectedCategories.filter(item => item.id !== selectedId);
			if (svg) svg.classList.add('hidden');
		}

		this.updateSearchBoxDisplay();
	}

	updateSearchBoxDisplay() {
		const selectedNames = this.selectedCategories.map(item => item.name);
		this.searchBoxTarget.value = selectedNames.join(', ');
	}

	clear() {
		this.searchBoxTarget.value = '';
		this.selectedCategories = [];

		this.closeDropdown();
		const url = new URL(window.location.href);
		url.searchParams.delete('page');
		url.searchParams.delete('categories');
		window.location.href = url.toString();
	}

	applySearch() {
		const url = new URL(window.location.href);
		url.searchParams.delete('categories');
		url.searchParams.set('page', '1');

		if (this.selectedCategories.length > 0) {
			const joinedIds = this.selectedCategories.map(item => item.id).join(',');
			url.searchParams.set('categories', joinedIds);
		}

		window.location.href = url.toString();
	}
}
