<!DOCTYPE html>  
<html lang="pt-BR">
  <head>
    <link rel= "stylesheet"href="style.css">
    <meta charset="UTF-8">
    <title>Gerar TXT com JS</title>
  </head>
  <body>
    <h3>Conteúdo do Arquivo:</h3>
    <textarea id="conteudo" rows="4" cols="30">Texto de exemplo...</textarea> <br>
    <form action="/processar_cadastro" method="POST">
     
      <label for="nome">Nome Completo:</label><br>
      <input type="text" id="conteudo1" name="nome" placeholder="Digite seu nome" required><br><br>  
     
      <label for="email">E-mail:</label><br>
      <input type="email" id="conteudo2" name="email" placeholder="seumail@exemplo.com"required>
      <br><br>
     
      <label for="senha">Senha:</label><br>
      <input type="password" id="conteudo3" name="senha" minlength="6" required>
      <br><br>
      <label for="nascimento">Data de Nascimento:</label><br>
      <input type="date" id="conteudo4" name="nascimneto"><br><br>
     
      <label> Genero:</label><br>
      <input type="radio" id="conteudo5" name="genero" value="masculino">
      <label for="masc">masculino</label>
      <input type="radio" id="conteudo6" name="genero" value="femenino">
      <label for="fem">Femenino</label>
     
      <!--<button type="submit">Cadastrar</button>-->
    </form>
    <button id="btnSalvar">Salvar .txt</button>
    <script src="sketch.js"></script>
  </body>
</html>