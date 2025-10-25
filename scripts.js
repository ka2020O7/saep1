document.addEventListener('DOMContentLoaded', function() {
    const formUsuario = document.getElementById('formCadastroUsuario');
    const mensagem = document.getElementById('mensagem');

    if (formUsuario) {
        formUsuario.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Limpar mensagem anterior
            mensagem.textContent = '';
            mensagem.className = 'mensagem';

            // Coletar dados do formulário
            const formData = {
                nome: document.getElementById('nome').value.trim(),
                email: document.getElementById('email').value.trim()
            };

            // Validação básica no cliente
            if (!formData.nome || !formData.email) {
                mensagem.textContent = 'Por favor, preencha todos os campos';
                mensagem.classList.add('erro');
                return;
            }

            if (!isValidEmail(formData.email)) {
                mensagem.textContent = 'Por favor, insira um email válido';
                mensagem.classList.add('erro');
                return;
            }

            try {
                const response = await fetch('cadastro_usuarios.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                const responseText = await response.text();
                console.log('Resposta do servidor:', responseText);

                try {
                    const data = JSON.parse(responseText);
                    if (data.status === 'success') {
                        mensagem.textContent = data.message;
                        mensagem.classList.add('sucesso');
                        formUsuario.reset();
                    } else {
                        mensagem.textContent = data.message || 'Erro ao processar a requisição';
                        mensagem.classList.add('erro');
                    }
                } catch (jsonError) {
                    console.error('Erro ao parsear JSON:', jsonError);
                    mensagem.textContent = 'Erro no formato da resposta do servidor: ' + responseText;
                    mensagem.classList.add('erro');
                }
            } catch (error) {
                console.error('Erro completo:', error);
                mensagem.textContent = 'Erro ao enviar o formulário: ' + error.message;
                mensagem.classList.add('erro');
            }
        });
    }
});

// Função auxiliar para validar email
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

document.getElementById('formCadastroTarefa')?.addEventListener('submit', function (event) {
    event.preventDefault();
    const descricao = document.getElementById('descricao').value;
    const setor = document.getElementById('setor').value;
    const usuario = document.getElementById('usuario').value;
    const prioridade = document.getElementById('prioridade').value;

    fetch('cadastro_tarefas.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ descricao, setor, usuario, prioridade })
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('mensagem').textContent = data;
    });
});

// Funções para carregar tarefas e usuários dinamicamente
// ...existing code...