<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Sistema Companhia Aérea</title>
  <style>
   body, html {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  height: 100vh;
  
  /* Degradê azul vertical */
background: linear-gradient(180deg, #d0eaff 0%, #f0faff 100%);


}


    /* Conteúdo topo */
    .conteudo {
      background-color: #2980b9; /* mesmo azul da navbar */
      color: white;
      padding: 30px 20px;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .conteudo h1 {
      margin: 0 0 10px 0;
      font-size: 2.5rem;
      letter-spacing: 2px;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.4);
    }

    .conteudo p {
      margin: 0;
      font-size: 1.2rem;
    }

    /* Navbar */
    ul.navbar {
      list-style: none;
      margin: 0;
      padding: 0;
      background-color: #3498db; /* azul um pouco mais claro */
      display: flex;
      justify-content: center;
      gap: 20px;
      height: 50px;
      align-items: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    ul.navbar li a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      padding: 10px 15px;
      display: block;
      transition: background-color 0.3s ease;
      border-radius: 4px;
    }

    ul.navbar li a:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>

  <div class="conteudo">
    <h1>✈️ Sistema Companhia Aérea ✈️</h1>
    <p>Bem-vindo ao sistema de gerenciamento da companhia aérea. Use o menu abaixo para acessar as funções.</p>
  </div>

  <ul class="navbar">
    <li><a href="form_passageiro.php">Gerenciar Passageiros</a></li>
    <li><a href="form_piloto.php">Gerenciar Pilotos</a></li>
    <li><a href="form_aeronave.php">Gerenciar Aeronaves</a></li>
    <li><a href="form_bagagem.php">Gerenciar Bagagens</a></li>
    <li><a href="form_reserva.php">Gerenciar Reservas</a></li>
    <li><a href="form_voo.php">Gerenciar Voos</a></li>
    <li><a href="form_manutencao.php">Gerenciar Manutenções</a></li>
  </ul>



</body>
</html>
