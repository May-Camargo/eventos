O Controller (Ex.: EventoController):
atua como intermediário entre a interface e os dados, recebendo requisições e chamando o Model para executar operações.
Ele instancia a classe EventoModel no construtor, garantindo acesso ao banco de dados via $pdo. Seus métodos representam as ações do sistema: listar() busca todos os eventos no Model e carrega a View responsável pela exibição;
buscarEvento() retorna um evento específico; cadastrar(), editar() e deletar() apenas delegam ao Model as operações de inserção, atualização e exclusão.

Já o Model (EventoModel):
é responsável pela lógica de dados, como consultas e manipulação no banco, enquanto a View (por exemplo, listar.php) cuida apenas da apresentação das informações ao usuário.
Assim, o Controller centraliza o fluxo da aplicação, mantendo separação clara entre regras de negócio (Model) e interface (View)

BD (Banco de Dados):O código faz parte da camada de Model no padrão MVC, pois cria a conexão com o banco de dados usando o PDO.
Ele define os dados de acesso e instancia o objeto $pdo, que será utilizado pelas classes de modelo para realizar operações como inserir, buscar e excluir dados.
O uso de try...catch garante o tratamento de erros, e a configuração de exceções facilita a identificação de problemas.
Assim, esse arquivo serve como base para o funcionamento do Model dentro da arquitetura MVC.

O index.php e o pagevento.php: funcionam como ponto central da aplicação, misturando funções de Controller e View no padrão MVC.
Ele recebe os dados do formulário (requisição POST), chama o ParticipanteController para cadastrar no banco e usa o ParticipanteModel para buscar os participantes.
A parte HTML exibe o formulário e a lista de dados, atuando como View. As principais classes são o ParticipanteController (controle), ParticipanteModel (dados) e o PDO (conexão com o banco).

O arquivo index (juntaos2.php): centraliza a aplicação, misturando Controller, Model e View.
Ele controla as ações (cadastrar e excluir junções), usa os Models (ParticipanteModel e EventoModel) e o PDO para acessar o banco, e exibe os dados no HTML.
Assim, funciona como um MVC básico, com as responsabilidades concentradas em um único arquivo.

https://www.canva.com/design/DAHEgdBaAHg/BW2XZ86PQ2huQhmMZCb9bQ/edit?utm_content=DAHEgdBaAHg&utm_campaign=designshare&utm_medium=link2&utm_source=sharebutton
