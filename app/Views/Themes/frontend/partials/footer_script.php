
<!-- SCRIPTS -->
<script src="<?= base_url('assets/frontend/js/jquery.js') ?>"></script>
<script src="<?= base_url('assets/frontend/js/plugins.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/frontend/js/init.js?v=' . time()) ?>"></script>

<script>
flatpickr("#datetime", {
    enableTime:    true,
    dateFormat:    "Y-m-d h:i K",
    minDate:       "today",
    disableMobile: true,
    defaultDate:   new Date(new Date().getTime() + 60 * 60000),
    onReady: function(selectedDates, dateStr, instance) {
        const now = new Date();
        instance.set("minDate", new Date(now.getTime() + 10 * 60000));
    },
    onOpen: function(selectedDates, dateStr, instance) {
        const now = new Date();
        instance.set("minDate", new Date(now.getTime() + 10 * 60000));
    },
    onChange: function(selectedDates, dateStr, instance) {
        const now      = new Date();
        const selected = selectedDates[0];
        const minFuture = new Date(now.getTime() + 10 * 60000);
        if (selected && selected.toDateString() === now.toDateString()) {
            instance.set("minTime", minFuture.getHours() + ":" + minFuture.getMinutes());
        } else {
            instance.set("minTime", "00:00");
        }
    }
});
</script>
