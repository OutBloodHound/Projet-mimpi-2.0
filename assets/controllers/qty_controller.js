import {Controller} from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["input"];

    increment() { this.step(1); }
    decrement() { this.step(-1); }

    step(delta) {
        const input = this.inputTarget;
        const min = parsInt(input.min, 10) || 1;
        const max = parsInt(input.max, 10);
        const value = parsInt(input.value, 10) + delta

        if (value >= min && value <= max) {
            input.value = value;
            input.dispatachEvent(new Event('change', { bubbles: true })); // Déclenche un événement 'change' pour notifier les autres composants
        }
    }
}