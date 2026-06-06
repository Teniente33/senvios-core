import Chart from 'chart.js/auto';

window.dashboardCharts = {

    init() {

        this.initShipments();
        this.initCouriers();
        this.initIncome();

    },

    initShipments() {

        const canvas =
            document.getElementById(
                'shipmentsChart'
            );

        if (!canvas) {
            return;
        }

        new Chart(canvas, {

            type: 'line',

            data: {
                labels:[
                    '14 may',
                    '15 may',
                    '16 may',
                    '17 may',
                    '18 may',
                    '19 may',
                    '20 may'
                ],

                datasets:[{
                    label:'Envíos',
                    data:[2,4,3,5,8,6,9],
                    borderColor:'#92c832',
                    backgroundColor:'rgba(146,200,50,.12)',
                    fill:true,
                    tension:.4
                }]
            }

        });

    },

    initCouriers() {

        const canvas =
            document.getElementById(
                'courierChart'
            );

        if (!canvas) {
            return;
        }

        new Chart(canvas, {

            type:'doughnut',

            data:{
                labels:[
                    'DHL',
                    'FedEx',
                    'UPS',
                    'Estafeta'
                ],

                datasets:[{
                    data:[40,30,20,10]
                }]
            }

        });

    },

    initIncome() {

        const canvas =
            document.getElementById(
                'incomeChart'
            );

        if (!canvas) {
            return;
        }

        new Chart(canvas, {

            type:'bar',

            data:{
                labels:[
                    'DHL',
                    'UPS',
                    'FedEx'
                ],

                datasets:[{
                    data:[2800,1400,2500]
                }]
            }

        });

    }

};

document.addEventListener(
    'DOMContentLoaded',
    () => dashboardCharts.init()
);
