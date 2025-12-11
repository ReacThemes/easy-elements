// doc ready
class StarterTemplates {
    constructor() {
        this.init();
    }
    init() {
        this.initIsotope();
        this.filterTemplates('all');
        // event listner for category change
        this.initCategoryFilters();
        this.initImporterModal();
    }
    initIsotope() {
        this.iso = null;
        let grid = document.querySelector('#easyel-importer-steps-grid');
        if(grid) {
            this.iso = new Isotope(grid, {
                itemSelector: '#easyel-importer-steps-grid .easyel-item',
                layoutMode: 'masonry'
            });
            this.iso.layout();
        }
    }

    filterTemplates(category) {
        let iso = this.iso;
        if(iso) {
            iso.arrange({
                filter: function() {
                    if(category == 'all') {
                        return true;
                    }
                    return this.getAttribute('data-category') === category;
                }
            });
        }
    }
    initCategoryFilters() {
        let categoryFilters = document.querySelectorAll('.easyel-grid-category-filter button');
        categoryFilters.forEach(categoryFilter => {
            categoryFilter.addEventListener('click', event => {
                let category = event.target.getAttribute('data-category');  
                this.filterTemplates(category);
            });
        });
    }
    showModal() {
        
    }
    initImporterModal() {
        document.querySelector(".easyel-importer-step-next-btn").onclick = function () {
            document.querySelector(".easyel-importer-modal-step-1").style.display = "none";
            document.querySelector(".easyel-importer-modal-step-2").style.display = "flex";
        
            let percent = 0;
            const fill = document.querySelector(".easyel-importer-step-progress-fill");
            const text = document.querySelector(".easyel-importer-step-progress-text");
        
            let timer = setInterval(() => {
                percent += 5;
                fill.style.width = percent + "%";
                text.textContent = percent + "% Completed";
        
                if (percent >= 100) {
                    clearInterval(timer);
                    setTimeout(() => {
                        document.querySelector(".easyel-importer-modal-step-2").style.display = "none";
                        document.querySelector(".easyel-importer-modal-step-3").style.display = "flex";
                    }, 500);
                }
            }, 300);
        };        
    }
    
}

document.addEventListener('DOMContentLoaded', function() {
    new StarterTemplates();
});