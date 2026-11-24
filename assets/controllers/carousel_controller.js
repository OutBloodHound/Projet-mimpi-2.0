import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["viewport", "slide", "pagination", "previousButton", "nextButton"];

    connect() {
        this.page = 0;
        this.pageCount = 1;
        this.onResize = () => this.refresh();
        window.addEventListener("resize", this.onResize);
        this.refresh();
    }

    disconnect() {
        window.removeEventListener("resize", this.onResize);
    }

    get perView() {
        if (this.slideTargets.length === 0) {
            return 1;
        }
        return Math.max(1, Math.round(this.viewportTarget.clientWidth / this.slideTargets[0].offsetWidth));
    }

    refresh() {
        const empty = this.slideTargets.length === 0;
        this.previousButtonTarget.classList.toggle("hidden", empty);
        this.nextButtonTarget.classList.toggle("hidden", empty);
        this.paginationTarget.classList.toggle("hidden", empty);

        if (empty) {
            return;
        }

        const count = Math.max(1, Math.ceil(this.slideTargets.length / this.perView));

        if (count !== this.pageCount) {
            this.pageCount = count;
            this.buildPagination();
        }

        this.goTo(Math.min(this.page, this.pageCount - 1), "auto");
    }

    buildPagination() {
        this.paginationTarget.replaceChildren();

        for (let i = 0; i < this.pageCount; i++) {
            const dot = document.createElement("button");
            dot.type = "button";
            dot.setAttribute("data-action", "carousel#goTo");
            dot.setAttribute("data-carousel-index-param", i);
            dot.setAttribute("aria-label", `Page ${i + 1}`);
            dot.className = "w-2.5 h-2.5 rounded-full bg-or/30 transition-colors hover:bg-orclair focus:outline-none focus:ring-2 focus:ring-or/50";
            this.paginationTarget.appendChild(dot);
        }
    }

    previous() {
        this.goTo(this.page - 1);
    }

    next() {
        this.goTo(this.page + 1);
    }

    goTo(eventOrPage, behavior = "smooth") {
        const page = typeof eventOrPage === "number"
            ? eventOrPage
            : Number(eventOrPage.params.index);

        if (page < 0 || page >= this.pageCount) {
            return;
        }

        const first = this.slideTargets[0];
        const slide = this.slideTargets[page * this.perView];

        if (!first || !slide) {
            return;
        }

        const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        this.viewportTarget.scrollTo({
            left: slide.offsetLeft - first.offsetLeft,
            behavior: reducedMotion ? "auto" : behavior,
        });

        this.paint(page);
    }

    update() {
        const first = this.slideTargets[0];

        if (!first) {
            return;
        }

        const step = (this.slideTargets[this.perView]?.offsetLeft ?? first.offsetLeft + this.viewportTarget.clientWidth) - first.offsetLeft;
        const scroll = Math.round(this.viewportTarget.scrollLeft / (step || this.viewportTarget.clientWidth));
        this.paint(Math.min(this.pageCount - 1, Math.max(0, scroll)));
    }

    paint(page) {
        this.page = page;
        this.previousButtonTarget.disabled = page === 0;
        this.nextButtonTarget.disabled = page >= this.pageCount - 1;

        [...this.paginationTarget.children].forEach((dot, index) => {
            const active = index === page;
            dot.setAttribute("aria-current", active ? "true" : "false");
            dot.classList.toggle("bg-or", active);
            dot.classList.toggle("bg-or/30", !active);
        });
    }
}