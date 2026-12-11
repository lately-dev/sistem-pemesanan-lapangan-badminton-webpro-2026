import $ from 'jquery';

$(function () {
    const data = window.scheduleData;

    $('#bookingForm').on('submit', function () {
        console.log('Form booking dikirim');
        console.log('Court:', $court.val());
        console.log('Start:', $start.val());
        console.log('End:', $end.val());
    });

    if (!data || !$('#scheduleBody').length) return;

    const $court = $('#court_available');
    const $start = $('#time_start');
    const $end = $('#time_end');
    const $date = $('#date_book');
    const $racket = $('#racket_quantity');
    const $button = $('#btn_booking');

    const toMinutes = (time) => {
        const [hour, minute] = time.split(':').map(Number);
        return hour * 60 + minute;
    };

    const toTime = (minutes) => {
        const hour = Math.floor(minutes / 60);
        const minute = minutes % 60;

        return `${String(hour).padStart(2, '0')}:${String(minute).padStart(2, '0')}`;
    };

    const formatRupiah = (amount) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(amount);
    };

    $('[data-bs-toggle="tooltip"]').each(function () {
        new bootstrap.Tooltip(this);
    });

    const getSelectedCourt = () => {
        return data.courts.find(
            court => court.id == $court.val()
        );
    };

    // Ambil waktu ketersediaan lapangan
    const getOperatingSlots = () => {
        if (!data.isOpen || !data.openTime || !data.closeTime) {
            return [];
        }

        const open = toMinutes(data.openTime);
        const close = toMinutes(data.closeTime);
        const slots = [];

        for (let time = open; time + 60 <= close; time += 60) {
            slots.push(toTime(time));
        }

        return slots;
    };

    // Cek ketersediaan rentang jadwal
    const isRangeAvailable = (courtId, startTime, endTime) => {
        const start = toMinutes(startTime);
        const end = toMinutes(endTime);

        return !data.bookings.some(booking => {
            if (booking.court_id != courtId) return false;

            const bookedStart = toMinutes(booking.start_time);
            const bookedEnd = toMinutes(booking.end_time);

            return start < bookedEnd && end > bookedStart;
        });
    };

    // Mengambil pilihan jam selesai berdasarkan ketersediaan
    const getAvailableEnds = (court, startTime) => {
        if (!court || !court.available || !startTime) return [];

        const start = toMinutes(startTime);
        const close = toMinutes(data.closeTime);
        const ends = [];

        for (let duration = 1; duration <= 4; duration++) {
            const end = start + (duration * 60);

            if (end > close) break;

            const endTime = toTime(end);

            if (isRangeAvailable(court.id, startTime, endTime)) {
                ends.push({
                    value: endTime,
                    duration: duration
                });
            }
        }

        return ends;
    };

    // Mengisi pilihan jam mulai
    const updateStartOptions = () => {
        const court = getSelectedCourt();
        const slots = getOperatingSlots();

        $start.empty().append(
            '<option value="">Pilih jam mulai</option>'
        );

        slots.forEach(time => {
            if (time < data.minimumStart) return;

            const ends = getAvailableEnds(court, time);

            if (ends.length > 0) {
                $start.append(
                    `<option value="${time}">${time.replace(':', '.')}</option>`
                );
            }
        });

        updateEndOptions();
    };

    // Mengisi pilihan jam selesai
    const updateEndOptions = () => {
        const court = getSelectedCourt();
        const startTime = $start.val();
        const previousEnd = $end.val();

        $end.empty().append(
            '<option value="">Pilih jam selesai</option>'
        );

        const ends = getAvailableEnds(court, startTime);

        ends.forEach(item => {
            $end.append(
                `<option value="${item.value}">${item.value.replace(':', '.')}</option>`
            );
        });

        if (ends.some(item => item.value === previousEnd)) {
            $end.val(previousEnd);
        }

        updateSummary();
        renderSchedule();
    };

    // Menghitung total biaya dan durasi
    const updateSummary = () => {
        const court = getSelectedCourt();
        const startTime = $start.val();
        const endTime = $end.val();
        const racketQuantity = Number($racket.val()) || 0;

        let duration = 0;

        if (startTime && endTime) {
            duration = (toMinutes(endTime) - toMinutes(startTime)) / 60;
        }

        const courtTotal = court ? court.price * duration : 0;
        const racketTotal = data.racketPrice * racketQuantity * duration;
        const total = courtTotal + racketTotal;

        $('#total_hours').text(`${duration} jam`);
        $('#court_total').text(formatRupiah(courtTotal));
        $('#racket_total').text(formatRupiah(racketTotal));
        $('#total_price').text(formatRupiah(total));

        const valid = (
            court &&
            court.available &&
            startTime &&
            endTime &&
            duration >= 1 &&
            duration <= 4 &&
            isRangeAvailable(court.id, startTime, endTime)
        );

        $button.prop('disabled', !valid);
    };

    // Merender schedule jadwal berdasarkan database
    const renderSchedule = () => {
        const slots = getOperatingSlots();
        const $body = $('#scheduleBody');

        $body.empty();

        if (!data.isOpen || slots.length === 0) {
            $body.append(`
                <tr>
                    <td colspan="${data.courts.length + 1}"
                        class="text-center text-secondary py-4">
                        Tempat tidak beroperasi pada tanggal ini.
                    </td>
                </tr>
            `);
            return;
        }

        const selectedCourt = getSelectedCourt();
        const selectedStart = $start.val();
        const selectedEnd = $end.val();

        slots.forEach(startTime => {
            const endTime = toTime(toMinutes(startTime) + 60);
            const isPastMinimum = startTime < data.minimumStart;
            const $row = $('<tr>');

            $('<td>').text(`${startTime} - ${endTime}`).appendTo($row);

            data.courts.forEach(court => {
                const $cell = $('<td>');

                if (!court.available || isPastMinimum) {
                    $cell.html(`
                        <span class="slot slot-unavailable">Tidak tersedia</span>
                    `);
                } else if (!isRangeAvailable(
                    court.id,
                    startTime,
                    endTime
                )) {
                    $cell.html(`
                        <span class="slot slot-booked">Telah dipesan</span>
                    `);
                } else {
                    const isSelected = (
                        selectedCourt &&
                        court.id == selectedCourt.id &&
                        selectedStart &&
                        selectedEnd &&
                        toMinutes(startTime) >= toMinutes(selectedStart) &&
                        toMinutes(endTime) <= toMinutes(selectedEnd)
                    );

                    const $slot = $('<button>', {
                        type: 'button',
                        class: isSelected
                            ? 'slot slot-selected'
                            : 'slot slot-available',
                        text: isSelected ? 'Dipilih' : 'Tersedia',
                        'data-court': court.id,
                        'data-start': startTime
                    });

                    $cell.append($slot);
                }

                $row.append($cell);
            });

            $body.append($row);
        });
    };

    // Update informasi lapangan yang dipilih
    const updateCourtInfo = () => {
        const court = getSelectedCourt();

        $('#selectedCourtName').text(court ? court.name : 'Pilih lapangan');

        $('#selectedCourtDescription').text(court?.description || 'Tidak ada deskripsi lapangan.');

        $('#btn_view_image').prop(
            'disabled',
            !court || !court.image
        );

        if (court?.image) {
            $('#selectedCourtImage').attr('src', court.image).attr('alt', `Gambar ${court.name}`);

            $('#imagePopupLabel').text(court.name);
        } else {
            $('#selectedCourtImage').attr('src', '');
        }
    };

    // Event ganti lapangan
    $court.on('change', function () {
        updateCourtInfo();
        updateStartOptions();
    });

    // Event ganti jam mulai
    $start.on('change', function () {
        updateEndOptions();
    });

    // Event ganti jam selesai
    $end.on('change', function () {
        updateSummary();
        renderSchedule();
    });

    // Event ganti jumlah raket
    $racket.on('input change', function () {
        const quantity = Math.max(
            0,
            Math.min(10, Number($(this).val()) || 0)
        );

        $(this).val(quantity);

        updateSummary();
    });

    // Event klik slot tersedia pada tabel
    $('#scheduleBody').on(
        'click',
        '.slot-available',
        function () {
            const courtId = $(this).data('court');
            const startTime = $(this).data('start');

            $court.val(courtId);
            updateCourtInfo();

            updateStartOptions();
            $start.val(startTime);

            updateEndOptions();
        }
    );

    $date.val(
        $('#scheduleDate').val()
    );

    updateCourtInfo();
    updateStartOptions();
});
