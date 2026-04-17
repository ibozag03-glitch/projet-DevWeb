import { useState } from "react";
import { Link } from "react-router-dom";
import { useNavigate } from "react-router-dom";

export default function Register() {

  const [nom, setNom] = useState("");
  const [prenom, setPrenom] = useState("");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [message, setMessage] = useState("");
  const navigate = useNavigate();
 const handleRegister = async () => {
  const formData = new FormData();

  formData.append("nom", nom);
  formData.append("prenom", prenom);
  formData.append("email", email);
  formData.append("password", password);

  const res = await fetch("http://localhost/projet-DevWeb/findit/api/register.php", {
    method: "POST",
    body: formData
  });

  const data = await res.json();
  console.log(data);
};
  return (
    <div className="h-screen flex items-center justify-center bg-gradient-to-br from-green-700 to-black">

      {/* retour */}
      <Link to="/" className="absolute top-6 left-6 text-white bg-white/10 px-4 py-2 rounded-lg backdrop-blur">
        ← Retour
      </Link>

      {/* card */}
      <div className="bg-white/10 backdrop-blur-lg p-8 rounded-2xl w-80 shadow-lg">

        <h2 className="text-white text-2xl font-bold mb-6 text-center">
          Inscription
        </h2>

        {/* message */}
        {message && (
          <p className="text-white text-sm text-center mb-3">
            {message}
          </p>
        )}

        {/* nom */}
        <input
          type="text"
          placeholder="Nom"
          className="w-full mb-4 px-4 py-3 rounded-lg bg-transparent border border-white/30 text-white placeholder-gray-300 focus:outline-none"
          onChange={(e) => setNom(e.target.value)}
        />

        {/* prenom */}
        <input
          type="text"
          placeholder="Prénom"
          className="w-full mb-4 px-4 py-3 rounded-lg bg-transparent border border-white/30 text-white placeholder-gray-300 focus:outline-none"
          onChange={(e) => setPrenom(e.target.value)}
        />


        {/* email */}
        <input
          type="email"
          placeholder="Email"
          className="w-full mb-4 px-4 py-3 rounded-lg bg-transparent border border-white/30 text-white placeholder-gray-300 focus:outline-none"
          onChange={(e) => setEmail(e.target.value)}
        />

        {/* password */}
        <input
          type="password"
          placeholder="Mot de passe"
          className="w-full mb-6 px-4 py-3 rounded-lg bg-transparent border border-white/30 text-white placeholder-gray-300 focus:outline-none"
          onChange={(e) => setPassword(e.target.value)}
        />

        {/* bouton */}
    <button
  type="button"
  onClick={handleRegister}
  className="w-full bg-green-500 hover:bg-green-600 text-white py-3 rounded-lg font-semibold"
>
  S'inscrire
</button>
      </div>
    </div>
  );
}