
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créditos: Son como niños</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; text-align: center; }
        .cast-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 20px; margin-top: 20px; }
        .actor-card { text-align: center; font-size: 0.9em; }
        .actor-card img { width: 100%; border-radius: 5px; margin-bottom: 5px; }
        .role { color: #666; font-style: italic; }
        .loading { text-align: center; color: #888; }
    </style>
</head>
<body>

<div class="container">
    <h1 id="movie-title">Cargando película...</h1>
    <h3>Reparto Principal</h3>
    <div id="cast-list" class="cast-grid">
        <p class="loading">Buscando créditos en la API...</p>
    </div>
</div>

<script>
    // REEMPLAZA ESTA KEY CON LA TUYA DE TMDB
    const API_KEY = ''; 
    const MOVIE_ID = '25709'; // ID de "Son como niños"
    const BASE_URL = 'https://api.themoviedb.org/3';
    const IMG_URL = 'https://image.tmdb.org/t/p/w200';

    async function getMovieCredits() {
        try {
            // 1. Obtener detalles de la película
            const movieRes = await fetch(`${BASE_URL}/movie/${MOVIE_ID}?api_key=${API_KEY}&language=es-ES`);
            const movieData = await movieRes.json();
            document.getElementById('movie-title').innerText = movieData.title;

            // 2. Obtener créditos (reparto)
            const creditsRes = await fetch(`${BASE_URL}/movie/${MOVIE_ID}/credits?api_key=${API_KEY}&language=es-ES`);
            const creditsData = await creditsRes.json();
            
            displayCast(creditsData.cast);
        } catch (error) {
            console.error("Error al obtener datos:", error);
            document.getElementById('cast-list').innerHTML = "<p>Error al cargar los créditos. Verifica tu API Key.</p>";
        }
    }

    function displayCast(cast) {
        const castList = document.getElementById('cast-list');
        castList.innerHTML = ''; // Limpiar mensaje de carga

        // Mostramos los primeros 12 actores
        cast.slice(0, 12).forEach(actor => {
            const card = document.createElement('div');
            card.className = 'actor-card';
            
            const photo = actor.profile_path 
                ? IMG_URL + actor.profile_path 
                : 'https://via.placeholder.com/200x300?text=No+Image';

            card.innerHTML = `
                <img src="${photo}" alt="${actor.name}">
                <strong>${actor.name}</strong>
                <p class="role">${actor.character}</p>
            `;
            castList.appendChild(card);
        });
    }

    getMovieCredits();
</script>

</body>
</html>