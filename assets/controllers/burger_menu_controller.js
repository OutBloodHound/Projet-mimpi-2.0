import  { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ['menu', 'overlay', 'catList', 'catArrow'];

    open() {
        this.menuTarget.classList.remove('-translate-x-full');
        this.overlayTarget.classList.remove('opacity-0', 'pointer-events-none');
        this.overlayTarget.classList.add('opacity-100', 'pointer-events-auto');
    }

    close() {
        this.menuTarget.classList.add('-translate-x-full');
        this.overlayTarget.classList.add('opacity-0', 'pointer-events-none');
        this.overlayTarget.classList.remove('opacity-100', 'pointer-events-auto');
    }

    toggleCategories() {
        const nowHidden = this.catListTarget.classList.toggle('hidden');
        this.catArrowTarget.textContent = nowHidden ? '▸' : '▾';
    }
}