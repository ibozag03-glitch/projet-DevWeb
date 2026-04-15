import { useState } from "react";
import { Link } from "react-router-dom";
import { useNavigate } from "react-router-dom";

export default function Login() {

  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [message, setMessage] = useState("");
  const navigate = useNavigate();
  const handleLogin = async () => {

    if (!email || !password) {
      setMessage("❌ Veuillez remplir tous les champs");
      return;
    }

    try {
      const res = await fetch("http://localhost/projet-DevWeb/FindIt/login.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          email,
          password
        })
      });
      if (data.message === "Login successful") {
        navigate("/ChatPage");
      }

      const data = await res.json();
      setMessage(data.message);

    } catch (error) {
      setMessage("❌ Erreur serveur");
    }
  };

  return (
    <div className="h-screen flex items-center justify-center bg-gradient-to-br from-blue-700 to-black">

      <Link to="/" className="absolute top-6 left-6 text-white bg-white/10 px-4 py-2 rounded-lg backdrop-blur">
        ← Retour
      </Link>

      <div className="bg-white/10 backdrop-blur-lg p-8 rounded-2xl w-80 shadow-lg">

        <h2 className="text-white text-2xl font-bold mb-6 text-center">
          Connexion
        </h2>

        {message && (
          <p className="text-white text-sm text-center mb-3">
            {message}
          </p>
        )}

        <input
          type="email"
          placeholder="Email"
          className="w-full mb-4 px-4 py-3 rounded-lg bg-transparent border border-white/30 text-white placeholder-gray-300"
          onChange={(e) => setEmail(e.target.value)}
        />

        <input
          type="password"
          placeholder="Mot de passe"
          className="w-full mb-6 px-4 py-3 rounded-lg bg-transparent border border-white/30 text-white placeholder-gray-300"
          onChange={(e) => setPassword(e.target.value)}
        />

        <button
          onClick={handleLogin}
          className="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg font-semibold"
        >
          Se connecter
        </button>

      </div>
    </div>
  );
}