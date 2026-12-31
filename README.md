
## Descrição

Inicialmente a validação estava sendo feito apenas por if else e por exceções (try e catch) utilizando formulario com metodo POST para pegar os valores digitados para serem tratados. Em seguida, ajustes para um novo tipo de validação que estou aprendendo recentemente (10/12/2026) utilizando classe e instanciando ela como objeto. Certamente tem jeitos melhores, eficazes e mais bem codificados da que estou fazendo, devido meu nivel de conhecimento. Nos proximos dias pode ser que tenha reajustes na validação, pois estou estudando e me aperfeiçoando, botando em pratica tudo aquilo que acho relevante pro momento.

## Ideia desse "projeto"

>Minha ideia é utilizar esse projeto para aprendizagem, utilizando formulario e pegando os valores e validando eles. Em breve pretendo vincular a um banco de dados, puxando informações para poder fazer login e validar os dados enviados e comparar se de fato os dados batem com oque está no banco de dados. Pretendo fazer um CRUD bem simples mas funcional, pois atualmente(17/12/2026) o login com email e senha consta valores padrões, e um select de cargo, sendo apenas para ilustração, validação de dados e praticar o redirecionamente de usuarios no sistema. Como dito anteriormente, se tratando de um projeto para aprendizagem, ele serve como uma linha do tempo, analisando minha evolução com a linguagem PHP.

## Tecnologias utilizadas

- PHP
- XAMPP
- VS Code

## Checagem de progresso
- [x] Validação de dados
- [x] Criação de Session com informações do usuário
- [x] Implementação de mensagens de erro após validação
- [x] Mostrando mensagem de erro na páginade login
- [x] Direcionamento de página após os dados estarem certo
- [x] Estilização basica de páginas
- [x] Criação do DB e integrando no sistema
- [ ] Criação de CRUD
- [ ] Separar classes em pastas e arquivos diferentes e instanciar em outros arquivos quando necessário

## Maquina do tempo

12/12/2026 - Inicializado reajuste de codigo utilizando classe e instanciando.

13/12/2026 - Reajustado codigo utiliando classe e instanciando. Utilização de tratamento de exceções e Session para armazenar informações do usuario e passar para outras páginas. Codigo ainda ta meio feio mas vou entender melhor ele e melhorar.

17/12/2026 - Criado nova Branch para melhoria no código da validação. desde o dia 14/12 estudando sobre classes e instanciamentos, tive uma certa melhora na codificação e entendimento. Fiz ajuste na senha, utilizando o hash, coisa basica que faz diferença quando o sistema vai ao ar. Em breve vou criar sessions de erro, informando qual o erro, sendo no email ou senha, e passando essa menssagem de erro pra tela de login.

19/12/2026 - Reajustado codigo onde é passado o objeto de ValidacaoDados como parametro para poder chamar os metodos de validar email e senha. Antes era feito o instanciamento da classe ValidacaoDados dentro da classe de Login. Agora ela é instanciada fora e passado objeto criado dela como parametro.

22/12/2026 - Criado sessions onde mostra mensagem de erro na tela de login. Inicialmente foi utilizado getCode do Exception para marcar os tipos erros, onde 1 seria erro no email, 2 erro na senha e 3 erro onde senha e email digitados não são iguais ao que o sistema identifica. Após, foi criado a classe email, senha e erroLogin, onde herdam as funcionalidades de Exception. Criado também o log, onde uma mensagem é adicionada no arquivo de "meus_logs" para que eu possa testar os codigos e ali mostrar onde deu problema ou onde deu problema.

26/12/2026 - Estilizado página index (login) e em brevemente as outras páginas serão também.
OBS: Criação do DB e integrando no sistema - foi criado DB porém ainda não foi integrado no sistema.

--------------------------------------------------------------------
29/12/2026 - Iniciado CRUD na branch refactor/validation-system


--------------------------------------------------------------------

30/12/2026 - Usado o conceito de COMPOSIÇÃO na validação de dados. Porém refiz o código e voltei como estava antes, pois entendi que a forma que eu usava ja era um tipo de composição mesmo passando o objeto de validarDados como parametro. Caso eu precise utilizar o objeto criado em outro lugar, o ideal é ja deixar instanciado.


### Perfil MyCompiler
Estou codificando no site MyCompiler, testando códigos e botando em prática o que estudo.
> <a href="https://www.mycompiler.io/my-programs" target="_blank">Perfil - MyCompiler</a>
