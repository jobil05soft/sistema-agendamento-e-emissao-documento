// app.js

// ========================================================
function dados_agendamento() {
    axios.defaults.withCredentials = true;

    axios({
        method: 'post',
        url: '?a=dados_agendamento',

        data: {
            text_nome: document.getElementById('text_nome').value,
            text_email: document.getElementById('text_email').value,
            text_telefone: document.getElementById('text_telefone').value,
            text_morada: document.getElementById('text_morada').value
        }
    });

}


function definir_horario(valor) {

    axios.defaults.withCredentials = true;

    axios({
        method: 'post',
        url: '?a=definir_horario',
        data: {
            text_horario: valor
        }
    });

    window.location.href = '?a=agendamento_resumo';
}

function cancelar_agendamento() {
    
    window.location.href = '?a=cancelar';
}

function buscar_requisitos() {
    axios.defaults.withCredentials = true;

    var id_documento = document.getElementById('combo').value;

    axios.get('?a=buscar_requisitos&id_documento=' + id_documento)
        .then(function (response) {
            console.log(response.data);
        });
}