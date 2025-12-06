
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
        selectable: false,
        events: '../core/backend/horarios-disponiveis.php', // Backend retorna as datas com horários disponíveis
        dateClick: function (info) {
            // Quando o usuário clica em uma data
            carregarHorarios(info.dateStr);
        }
    });
    calendar.render();
});

function carregarHorarios(data) {

    // Requisição AJAX para buscar horários disponíveis
    fetch('../core/backend/horarios-por-data.php?data=' + data)
        .then(response => response.json())
        .then(data => {
            const horariosDiv = document.getElementById('horarios-list');

            if (data == '') {

                horariosDiv.innerHTML = '<p>Não tem horas disponiveis</p>';
            } else {

                horariosDiv.innerHTML = ''; // Limpa a lista de horários
                data.forEach(horario => {
                    const horarioBtn = document.createElement('button');
                    horarioBtn.textContent = horario.hora;
                    horarioBtn.onclick = () => selecionarHorario(horario.id_hora);
                    horariosDiv.appendChild(horarioBtn);
                });
            }

        });



}

function selecionarHorario(idHorario) {
    // Código para submeter ou finalizar a seleção

    window.location.href = '?a=definir_horario&id_horario=' + idHorario;

}