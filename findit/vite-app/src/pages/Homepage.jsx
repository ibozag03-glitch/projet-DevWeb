import { Link } from "react-router-dom";
export default function Homepage () {
    return (
        <div className="h-screen flex flex-col items-center justify-center bg-gray-900 text-white px-6">
            {/* ici le titre de la page */}
            <h1 className=" text-5xl font bold mb-4">
                 FindIt
                </h1>
            <p className="text-center text-gray-300 max-w-md mb-8">
                Dans cette partie vous pouvez chatter avec des utilisateurs du monde entier.
                </p>
                {/* ici les boutons pour se connecter ou s'inscrire */}
                <div className="flex items-center justify-center h-screen bg-black">
                    <Link to="chat">
                    <button className="bg-green-500 px-6 rounded-lg text-white text-lg">
                        Message</button>
                        </Link>
                
                    </div>
        </div>
    )
}