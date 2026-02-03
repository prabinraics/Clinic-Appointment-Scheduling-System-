document.addEventListener('DOMContentLoaded', function () {
    const doctorSelect = document.getElementById('doctor_id');
    const dateInput = document.getElementById('date');
    const timeInput = document.getElementById('time');
    const checkBtn = document.getElementById('checkBtn');
    const submitBtn = document.getElementById('submitBtn');
    const statusSpan = document.getElementById('availability-status');
    const scheduleInfo = document.getElementById('schedule-info');
    const availDaysSpan = document.getElementById('avail-days');
    const workHoursSpan = document.getElementById('work-hours');

    if (doctorSelect) {
        doctorSelect.addEventListener('change', function () {
            const doctorId = this.value;
            if (doctorId) {
                // Fetch schedule
                fetch('../../ajax/get_doctor_schedule.php?doctor_id=' + doctorId)
                    .then(response => response.json())
                    .then(data => {
                        scheduleInfo.style.display = 'block';
                        availDaysSpan.textContent = data.available_days;
                        workHoursSpan.textContent = data.working_hours_start + ' - ' + data.working_hours_end;
                    });
            } else {
                scheduleInfo.style.display = 'none';
            }
        });
    }

    if (checkBtn) {
        checkBtn.addEventListener('click', function () {
            const doctorId = doctorSelect.value;
            const date = dateInput.value;
            const time = timeInput.value;

            if (!doctorId || !date || !time) {
                statusSpan.textContent = 'Please fill all fields.';
                statusSpan.style.color = 'red';
                return;
            }

            const formData = new FormData();
            formData.append('doctor_id', doctorId);
            formData.append('date', date);
            formData.append('time', time);

            const csrfToken = document.querySelector('input[name="csrf_token"]');
            if (csrfToken) {
                formData.append('csrf_token', csrfToken.value);
            }

            fetch('../../ajax/check_timeslot.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    if (data === 'available') {
                        statusSpan.textContent = 'Available!';
                        statusSpan.style.color = 'green';
                        submitBtn.disabled = false;
                    } else {
                        statusSpan.textContent = 'Not Available.';
                        statusSpan.style.color = 'red';
                        submitBtn.disabled = true;
                    }
                });
        });
    }
});
