// doc ready
class StarterTemplates {
    constructor() {
        this.init();
        this.currentTemplate = {};
    }
    init() {
        this.initIsotope();
        this.initCategoryFilters();
        this.filterTemplates('all');
        this.initImporterModal();
    }
    initIsotope() {
        this.iso = null;
        let grid = document.querySelector('#easyel-importer-steps-grid');
        if (grid) {
            this.iso = new Isotope(grid, {
                itemSelector: '#easyel-importer-steps-grid .easyel-item',
                layoutMode: 'masonry'
            });
            this.iso.layout();
        }
    }

    filterTemplates(category) {
        let iso = this.iso;
        if (iso) {
            iso.arrange({
                filter: function () {
                    if (category == 'all') {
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
        document.querySelector('#easyel-importer-modal').style.display = 'flex';
        // activate first step
        document.querySelector('.easyel-importer-modal-step-1').style.display = 'flex';
        document.querySelector('.easyel-importer-modal-step-2').style.display = 'none';
        document.querySelector('.easyel-importer-modal-step-3').style.display = 'none';
    }
    closeModal() {
        document.querySelector('#easyel-importer-modal').style.display = 'none';
    }
    initImporterModal() {
        document.querySelectorAll('.easyel-import-btn').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.currentTemplate = {
                    importFileUrl: btn.getAttribute('data-import-file-url'),
                    importFileKitUrl: btn.getAttribute('data-import-file-kit-url'),
                    importFileEasyelSettingsUrl: btn.getAttribute('data-import-file-easyel-settings-url'),
                    defaultHomepage: btn.getAttribute('data-default-homepage')
                };
                this.showModal();
            })
        });
        document.querySelector('.easyel-importer-modal-closer').addEventListener('click', () => {
            this.closeModal();
        })

        const nextBtn = document.querySelector(".easyel-importer-step-next-btn");
        if (nextBtn) {
            nextBtn.onclick = () => {
                this.startImport();
            };
        }
    }

    async startImport() {
        document.querySelector(".easyel-importer-modal-step-1").style.display = "none";
        document.querySelector(".easyel-importer-modal-step-2").style.display = "flex";

        const fill = document.querySelector(".easyel-importer-step-progress-fill");
        const text = document.querySelector(".easyel-importer-step-progress-text");

        const updateProgress = (percent, message) => {
            fill.style.width = percent + "%";
            text.textContent = message;
        };

        try {
            // 1. Install Plugins
            updateProgress(5, "Checking Plugins...");
            await this.processPlugins(updateProgress);

            // 2. Install Theme
            updateProgress(40, "Checking Theme...");
            await this.processTheme(updateProgress);

            // 3. Import Content
            updateProgress(60, "Importing Content...");
            await this.importContent(updateProgress);

            updateProgress(100, "Completed!");

            setTimeout(() => {
                document.querySelector(".easyel-importer-modal-step-2").style.display = "none";
                document.querySelector(".easyel-importer-modal-step-3").style.display = "flex";
            }, 500);

        } catch (error) {
            alert("Error: " + error.message);
            this.closeModal();
            // Reset modal state if needed
            document.querySelector(".easyel-importer-modal-step-1").style.display = "flex";
            document.querySelector(".easyel-importer-modal-step-2").style.display = "none";
        }
    }

    async processPlugins(updateProgress) {
        const plugins = document.querySelectorAll('.easyel-plugin-item');
        let total = plugins.length;
        let current = 0;
        let step = 30 / (total || 1);

        for (const plugin of plugins) {
            const slug = plugin.getAttribute('data-slug');
            const source = plugin.getAttribute('data-source');
            const isActive = plugin.getAttribute('data-active') === 'true';

            if (!isActive) {
                const isInstalled = plugin.getAttribute('data-installed') === 'true';

                try {
                    if (!isInstalled) {
                        updateProgress(10 + (current * step), `Installing ${slug}...`);
                        await this.installPlugin(slug, source);
                    }

                    updateProgress(10 + (current * step) + (step / 2), `Activating ${slug}...`);
                    await this.activatePlugin(slug);
                } catch (e) {
                    console.error(`Failed to install/activate ${slug}:`, e);
                }
            }
            current++;
        }
    }

    async installPlugin(slug, source) {
        return this.ajaxRequest('easyel_install_plugin', { slug, source });
    }

    async activatePlugin(slug) {
        return this.ajaxRequest('easyel_activate_plugin', { slug });
    }

    async processTheme(updateProgress) {
        const themeCheckbox = document.querySelector('input[name="recommened-theme"]');
        if (themeCheckbox && themeCheckbox.checked) {
            const slug = themeCheckbox.value;
            const source = themeCheckbox.getAttribute('data-source');

            const isInstalled = themeCheckbox.getAttribute('data-installed') === 'true';

            if (!isInstalled) {
                updateProgress(45, `Installing Theme ${slug}...`);
                await this.installTheme(slug, source);
            }

            updateProgress(50, `Activating Theme ${slug}...`);
            await this.activateTheme(slug);
        }
    }

    async installTheme(slug, source) {
        return this.ajaxRequest('easyel_install_theme', { slug, source });
    }

    async activateTheme(slug) {
        return this.ajaxRequest('easyel_activate_theme', { slug });
    }

    async importContent(updateProgress) {
        if (this.currentTemplate.importFileUrl) {
            updateProgress(70, "Importing Content...");

            let activatedTheme = '';
            const themeCheckbox = document.querySelector('input[name="recommened-theme"]');
            if (themeCheckbox && themeCheckbox.checked) {
                activatedTheme = themeCheckbox.value;
            }

            await this.ajaxRequest('easyel_import_content', {
                import_file_url: this.currentTemplate.importFileUrl,
                import_file_kit_url: this.currentTemplate.importFileKitUrl,
                import_file_easyel_settings_url: this.currentTemplate.importFileEasyelSettingsUrl,
                default_homepage: this.currentTemplate.defaultHomepage,
                activated_theme: activatedTheme
            });
        }
    }

    ajaxRequest(action, data) {
        return new Promise((resolve, reject) => {
            jQuery.ajax({
                url: easyElementsStarterTemplatesajax.ajaxUrl,
                type: 'POST',
                data: {
                    action: action,
                    security: easyElementsStarterTemplatesajax.nonce,
                    ...data
                },
                success: (response) => {
                    if (response.success) {
                        resolve(response);
                    } else {
                        // If plugin already installed, it might return error but we can proceed to activate
                        const message = (response.data && response.data.message) ? response.data.message : 'Unknown error';

                        if (message.includes('already installed') || message.includes('Destination folder already exists')) {
                            resolve(response);
                        } else {
                            console.error('Import Error:', response);
                            reject(new Error(message));
                        }
                    }
                },
                error: (err) => {
                    console.error('AJAX Error:', err);
                    reject(new Error("AJAX Error: " + err.statusText));
                }
            });
        });
    }

}

document.addEventListener('DOMContentLoaded', function () {
    new StarterTemplates();
});