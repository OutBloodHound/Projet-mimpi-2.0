import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ['fallback'];
    static values = { delay: { type: Number, default: 400} };

    connect() {
        this.timeout = null;
        // Masque le bouton uniquement si Stimulus fonctionne
        if (this.hasFallbackTarget) {
            this.fallbackTarget.classList.add('hidden');
        }
    }

    disconnect() {
        clearTimeout(this.timeout);
    }

    submit() {
        clearTimeout(this.timeout);
        this.timeout = setTimeout(() => {
            if (this.element.requestSubmit) {
                this.element.requestSubmit();
            } else {
                this.element.submit();
            }
        }, this.delayValue);
    }

    cancel() {
        clearTimeout(this.timeout);
    }
}