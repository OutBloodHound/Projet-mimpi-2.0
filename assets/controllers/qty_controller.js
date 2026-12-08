import {Controller} from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["input"];

    increment() { this.step(1); }
    decrement() { this.step(-1); }

    step(delta) {
        const input = this.inputTarget;
        const min = parseInt(input.min, 10) || 1;
        const max = parseInt(input.max, 10);
        const value = parseInt(input.value, 10) + delta

        if (value >= min && value <= max) {
            input.value = value;
            input.dispatchEvent(new Event('change', { bubbles: true })); // Déclenche un événement 'change' pour notifier les autres composants
        }
    }
}