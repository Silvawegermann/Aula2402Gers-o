<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Calculadora Simples</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .calculadora {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      width: 300px;
      text-align: center;
    }

    input, select, button {
      width: 100%;
      margin: 8px 0;
      padding: 8px;
      font-size: 16px;
    }

    #resultado {
      margin-top: 10px;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <div class="calculadora">
    <h2>Calculadora</h2>

    <input type="number" id="num1" placeholder="Digite o primeiro número">

    <input type="number" id="num2" placeholder="Digite o segundo número">

    <select id="operacao">
      <option value="1">Soma (+)</option>
      <option value="2">Subtração (-)</option>
      <option value="3">Multiplicação (×)</option>
      <option value="4">Divisão (÷)</option>
    </select>

    <button onclick="calcular()">Calcular</button>

    <div id="resultado"></div>
  </div>

  <script>
    function calcular() {
      const operacao = document.getElementById("operacao").value;
      const num1 = parseFloat(document.getElementById("num1").value);
      const num2 = parseFloat(document.getElementById("num2").value);
      let resultado;

      if (isNaN(num1) || isNaN(num2)) {
        document.getElementById("resultado").innerText = "Digite números válidos!";
        return;
      }

      switch (operacao) {
        case "1":
          resultado = num1 + num2;
          break;
        case "2":
          resultado = num1 - num2;
          break;
        case "3":
          resultado = num1 * num2;
          break;
        case "4":
          if (num2 === 0) {
            document.getElementById("resultado").innerText = "Erro: divisão por zero!";
            return;
          }
          resultado = num1 / num2;
          break;
      }

      document.getElementById("resultado").innerText =
        `Resultado: ${resultado}`;
    }
  </script>

</body>
</html>