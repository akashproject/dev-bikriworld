document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');
    
    if (activeTab === 'addresses' || activeTab === 'address') {
        const addressTabTrigger = document.querySelector('#v-pills-address-tab');
        if (addressTabTrigger) {
            const tab = new bootstrap.Tab(addressTabTrigger);
            tab.show();
        }
    } else if (activeTab === 'orders' || activeTab === 'order') {
        const ordersTabTrigger = document.querySelector('#v-pills-orders-tab');
        if (ordersTabTrigger) {
            const tab = new bootstrap.Tab(ordersTabTrigger);
            tab.show();
        }
    }
});
