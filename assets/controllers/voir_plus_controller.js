import { Controller} from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["grid", "button"];
    static values = { limit: { type: Number, default: 8 } };

    showMore() {
        const hidden = this.gridTarget.querySelectorAll('.produit-card.hidden');
        for (let i = 0; i < Math.min(this.limitValue, hidden.length); i++) {
            hidden[i].classList.remove('hidden');
        }
        if (this.gridTarget.querySelectorAll('.produit-card.hidden').length === 0) {
            this.buttonTarget.remove();
        }
    }
}