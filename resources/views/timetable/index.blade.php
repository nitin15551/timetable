<!DOCTYPE html>
<html>
<head>
    <title>School Timetable</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 10px; text-align: center; }
        th { background: #f2f2f2; }
        input { width: 100%; border: none; text-align: center; }
    </style>
</head>
<body>
<h2>School Timetable</h2>
<table>
    <tr>
        <th>Day / Time</th>
        <th>9:25–10:05</th>
        <th>10:05–10:45</th>
        <th>11:10–11:50</th>
        <th>11:50–12:30</th>
        <th>1:10–1:50</th>
        <th>1:50–2:30</th>
        <th>2:35–3:15</th>
    </tr>
    @foreach(['MON','TUE','WED','THU','FRI'] as $day)
        <tr>
            <td>{{ $day }}</td>
            @foreach(['9:25-10:05','10:05-10:45','11:10-11:50','11:50-12:30','1:10-1:50','1:50-2:30','2:35-3:15'] as $slot)
                <td contenteditable="true"
                    data-day="{{ $day }}"
                    data-slot="{{ $slot }}">
                    {{ $timetable[$day]->where('time_slot',$slot)->first()->subject ?? '' }}
                </td>
            @endforeach
        </tr>
    @endforeach
</table>





<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function () {
        const csrf = $('meta[name="csrf-token"]').attr('content');

        function saveCell(td) {
            const $td = $(td);
            const day = $td.data('day');
            const slot = $td.data('slot');
            const subject = $td.text().trim();

            if (!day || !slot) return;

            $td.addClass('saving');

            $.ajax({
                url: "{{ route('timetable.store') }}",
                method: "POST",
                data: { day: day, time_slot: slot, subject: subject },
                headers: { "X-CSRF-TOKEN": csrf }
            })
                .done(function(res){
                    $td.addClass('saved');
                    setTimeout(() => $td.removeClass('saved'), 900);
                })
                .fail(function(xhr){
                    alert("Save failed (" + xhr.status + "): " + (xhr.responseText || ''));
                })
                .always(function(){
                    $td.removeClass('saving');
                });
        }
        $(document).on("blur", 'td[contenteditable="true"]', function () {
            saveCell(this);
        });
        $(document).on("keydown", 'td[contenteditable="true"]', function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                $(this).blur();
            }
        });
    });
</script>


</body>
</html>
