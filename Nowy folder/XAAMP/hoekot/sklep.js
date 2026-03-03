
const container = document.getElementById("loginContainer");

container.innerHTML = `
  <h2>Logowanie</h2>
  <input type="text" id="loginUser" placeholder="Login" style="padding:10px; margin:5px; border-radius:8px; border:1px solid #ccc;">
  <input type="password" id="loginPass" placeholder="Hasło" style="padding:10px; margin:5px; border-radius:8px; border:1px solid #ccc;">
  <br>
  <button id="loginBtn" class="button">Zaloguj</button>
  <p id="loginMsg"></p>
`;

document.getElementById("loginBtn").addEventListener("click", function () {
  const user = document.getElementById('loginUser').value;
  const pass = document.getElementById('loginPass').value;

  if (user === 'admin' && pass === '1234') {
    document.getElementById('loginMsg').innerText = 'Zalogowano pomyślnie!';
  } else {
    document.getElementById('loginMsg').innerText = 'Błędny login lub hasło';
  }
});
