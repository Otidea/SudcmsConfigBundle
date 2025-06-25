import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	static values = {
		menus: Array,
		textColor: String,
		secondTextColor: String,
		thirdTextColor: String,
		textBackgroundHoverColor: String,
		secondTextBackgroundHoverColor: String,
		thirdTextBackgroundHoverColor: String,
		textHoverColor: String,
		secondTextHoverColor: String,
		thirdTextHoverColor: String,
	}

	connect() {
		this.isOpen = false;
		this.submenuCols = [
			document.getElementById("submenu-col-1"),
			document.getElementById("submenu-col-2"),
			document.getElementById("submenu-col-3")
		];
		const burgerButtonMenu = document.getElementById("burger-button-menu");
		const logoTopLeft = document.getElementById("logo-top-left");

		burgerButtonMenu.addEventListener("click", () => {
			this.isOpen = !this.isOpen;
			if (this.isOpen) {
				logoTopLeft.classList.add('hidden');
				burgerButtonMenu.parentElement.parentElement.classList.remove('justify-between');
				burgerButtonMenu.parentElement.parentElement.classList.add('justify-end');
			} else {
				logoTopLeft.classList.remove('hidden');
				burgerButtonMenu.parentElement.parentElement.classList.remove('justify-end');
				burgerButtonMenu.parentElement.parentElement.classList.add('justify-between');
			}
		});

		this.parentMenuButtons = document.querySelectorAll(".parentmenu-button");

		this.parentMenuButtons.forEach(button => {
			button.addEventListener("mouseover", (event) => {
				for (let i = 0; i < this.submenuCols.length; i++) {
					this.submenuCols[i].innerHTML = "";
				}
				this.parentMenuButtons.forEach(button => button.classList.remove("bg-" + this.textBackgroundHoverColorValue));
				event.target.classList.add("bg-" + this.textBackgroundHoverColorValue);
				const currentMenu = this.menusValue.find(menu => menu.id === event.currentTarget.dataset.menuId);
				this.renderSubmenu(currentMenu, 0);
			});
		});
	}

	renderSubmenu(menu, level) {
		// Vérifie si on a une colonne dispo pour ce niveau
		if (!this.submenuCols[level]) return;

		// Nettoyage des colonnes suivantes
		for (let i = level; i < this.submenuCols.length; i++) {
			this.submenuCols[i].innerHTML = "";
		}

		// Vérification que le menu existe
		if (!menu || !menu.children) return;

		// Ajout des sous-menus dans la colonne correspondante
		menu.children.forEach(submenu => {
			const submenuElement = document.createElement("li");
			submenuElement.classList.add("w-full");

			const textColor = level % 2 === 0 ? "text-" + this.secondTextColorValue : "text-" + this.thirdTextColorValue;
			const textBackgroundHoverClass = level % 2 === 0 ? "hover:bg-" + this.secondTextBackgroundHoverColorValue : "hover:bg-" + this.thirdTextBackgroundHoverColorValue;
			const textHoverClass = level % 2 === 0 ? "hover:text-" + this.secondTextHoverColorValue : "hover:text-" + this.thirdTextHoverColorValue;
			const textCurrentBackgroundClass = level % 2 === 0 ? "bg-" + this.secondTextBackgroundHoverColorValue : "bg-" + this.thirdTextBackgroundHoverColorValue;
			const textCurrentColorClass = level % 2 === 0 ? "text-" + this.secondTextHoverColorValue : "text-" + this.thirdTextHoverColorValue;

			submenuElement.dataset.submenu = JSON.stringify(submenu);

			// Vérifie si on a encore une colonne après ce niveau
			const hasNextColumn = level + 1 < this.submenuCols.length;

			if (submenu.children.length > 0 && hasNextColumn) {
				// Ajoute un bouton SEULEMENT si une colonne est dispo après
				submenuElement.innerHTML = `
					<button type="button" class="parentmenu-button w-full h-full flex items-center justify-between gap-4 px-4 py-2 ${textColor} ${textBackgroundHoverClass} ${textHoverClass}">
						${submenu.title}
						<i class="fa-solid fa-arrow-right"></i>
					</button>`;

				// Ajout du listener pour afficher le sous-menu suivant
				submenuElement.addEventListener("mouseover", (event) => {
					if (event.target.localName === "button") {
						const parentMenuButtons = this.submenuCols[level].getElementsByClassName("parentmenu-button");
						[...parentMenuButtons].forEach(button => {
							button.classList.remove(textCurrentBackgroundClass, textCurrentColorClass)
							button.classList.add(textColor);
						});
						event.target.classList.remove(textColor);
						event.target.classList.add(textCurrentBackgroundClass, textCurrentColorClass);
						const currentSubmenu = JSON.parse(event.currentTarget.dataset.submenu);
						this.renderSubmenu(currentSubmenu, level + 1);
					}
				});
			} else {
				// Si c'est le dernier niveau ou pas de colonne dispo après, mettre un lien direct
				submenuElement.innerHTML = `<a href="${submenu.url}" class="h-full flex items-center justify-start px-4 py-2 ${textColor} ${textBackgroundHoverClass} ${textHoverClass}">
					${submenu.title}
				</a>`;
			}

			// Vérifie si la colonne actuelle existe avant d'ajouter l'élément
			if (this.submenuCols[level]) {
				this.submenuCols[level].appendChild(submenuElement);
			}
		});
	}
}
