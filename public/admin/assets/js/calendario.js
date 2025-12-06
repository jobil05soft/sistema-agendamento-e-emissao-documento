
document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'PT-BR',
        initialView: 'dayGridMonth',
        buttonText: {
            today: 'Hoje',
            previous: 'Proximo',
            month: 'Mês',
        },
        selectable: true,
        events: '../../core/backend/horarios-disponiveis.php', // Backend retorna as datas com horários disponíveis
        dateClick: function (info) {
            // Quando o admin clicar em uma data, exibir o modal
            const selectedDate = info.dateStr; // Data clicada no formato YYYY-MM-DD
            document.getElementById('dateInput').value = selectedDate;
            $('#addDateModal').modal('show');
        },
    });
    calendar.render();
});




$('#addDateForm').on('submit', function (e) {
    e.preventDefault();

    const formData = $(this).serialize();

    $.post('/backend/add-horarios.php', formData, function (response) {
        const res = JSON.parse(response);
        if (res.status === 'success') {
            alert('Horário adicionado com sucesso!');
            $('#addDateModal').modal('hide');
            calendar.refetchEvents(); // Atualiza os eventos no calendário
        } else {
            alert(res.message);
        }
    });
});



