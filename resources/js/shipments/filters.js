
window.shipmentFilters = {

    init() {

        const cards =
            document.querySelectorAll(
                '[data-status-filter]'
            );

        if (!cards.length) {
            return;
        }

        const shipments =
            document.querySelectorAll(
                '.shipment-card'
            );

        const searchInput =
            document.getElementById(
                'shipmentSearch'
            );

        const carrierFilter =
            document.getElementById(
                'carrierFilter'
            );

        const statusFilter =
            document.getElementById(
                'statusFilter'
            );

        const dateFilter =
            document.getElementById(
                'dateFilter'
            );

        let activeStatus = '';

        const applyFilters = () => {

            const search =
                searchInput.value.toLowerCase();

            shipments.forEach(item => {

                const matchesSearch =
                    !search ||
                    item.dataset.search.includes(search);

                item.style.display =
                    matchesSearch
                        ? ''
                        : 'none';

            });

        };

        searchInput.addEventListener(
            'keyup',
            applyFilters
        );

    }

};

document.addEventListener(
    'DOMContentLoaded',
    () => shipmentFilters.init()
);
