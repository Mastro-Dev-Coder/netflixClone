<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Movie;
use Illuminate\Support\Str;

class NetflixSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Originali Netflix', 'slug' => 'originali-netflix'],
            ['name' => 'Film di tendenza', 'slug' => 'film-di-tendenza'],
            ['name' => 'Commedie', 'slug' => 'commedie'],
            ['name' => 'Azione', 'slug' => 'azione'],
            ['name' => 'Thriller', 'slug' => 'thriller'],
            ['name' => 'Horror', 'slug' => 'horror'],
            ['name' => 'Sci-Fi', 'slug' => 'sci-fi'],
            ['name' => 'Drammi', 'slug' => 'drammi'],
            ['name' => 'Documentari', 'slug' => 'documentari'],
            ['name' => 'Serie TV', 'slug' => 'serie-tv'],
        ];

        $videoUrls = [
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerMeltdowns.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/Sintel.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/SubaruOutbackOnStreetAndDirt.mp4',
        ];

        // Film e serie REALI
        $moviesData = [
            // Azione
            ['title' => 'The Matrix', 'description' => 'Un hacker scopre la terribile verità sulla sua realtà e la sua missione per liberare l\'umanità.', 'year' => 1999, 'duration' => 136, 'rating' => 87, 'category' => 'azione', 'director' => 'Lana Wachowski', 'cast' => 'Keanu Reeves, Laurence Fishburne', 'tags' => 'azione,sci-fi', 'is_featured' => true],
            ['title' => 'Avengers: Endgame', 'description' => 'Gli Avengers si riuniscono per invertire i danni causati da Thanos.', 'year' => 2019, 'duration' => 181, 'rating' => 94, 'category' => 'azione', 'director' => 'Anthony Russo', 'cast' => 'Robert Downey Jr., Chris Evans', 'tags' => 'azione,avventura', 'is_featured' => true],
            ['title' => 'Mad Max: Fury Road', 'description' => 'In un futuro post-apocalittico, una donna ribelle si unisce a un guerriero.', 'year' => 2015, 'duration' => 120, 'rating' => 90, 'category' => 'azione', 'director' => 'George Miller', 'cast' => 'Tom Hardy, Charlize Theron', 'tags' => 'azione,avventura', 'is_featured' => false],
            ['title' => 'John Wick', 'description' => 'Un ex killer rientra nel mondo degli omicidi per vendicare il suo cane.', 'year' => 2014, 'duration' => 101, 'rating' => 86, 'category' => 'azione', 'director' => 'Chad Stahelski', 'cast' => 'Keanu Reeves', 'tags' => 'azione,thriller', 'is_featured' => false],
            ['title' => 'Die Hard', 'description' => 'Un poliziotto deve fermare una banda di terroristi in un grattacielo.', 'year' => 1988, 'duration' => 132, 'rating' => 85, 'category' => 'azione', 'director' => 'John McTiernan', 'cast' => 'Bruce Willis, Alan Rickman', 'tags' => 'azione,thriller', 'is_featured' => false],
            
            // Film di tendenza
            ['title' => 'Oppenheimer', 'description' => 'La storia del padre della bomba atomica J. Robert Oppenheimer.', 'year' => 2023, 'duration' => 180, 'rating' => 91, 'category' => 'film-di-tendenza', 'director' => 'Christopher Nolan', 'cast' => 'Cillian Murphy, Emily Blunt', 'tags' => 'dramma,storia', 'is_featured' => true],
            ['title' => 'Barbie', 'description' => 'La bambola più famosa affronta un\'avventura nel mondo reale.', 'year' => 2023, 'duration' => 114, 'rating' => 88, 'category' => 'film-di-tendenza', 'director' => 'Greta Gerwig', 'cast' => 'Margot Robbie, Ryan Gosling', 'tags' => 'commedia,avventura', 'is_featured' => true],
            ['title' => 'Dune', 'description' => 'Un giovane principe deve controllare la spezia più preziosa dell\'universo.', 'year' => 2021, 'duration' => 155, 'rating' => 89, 'category' => 'film-di-tendenza', 'director' => 'Denis Villeneuve', 'cast' => 'Timothée Chalamet, Zendaya', 'tags' => 'sci-fi,avventura', 'is_featured' => true],
            ['title' => 'Top Gun: Maverick', 'description' => 'Il leggendario pilota Maverick addestra una nuova generazione di piloti.', 'year' => 2022, 'duration' => 131, 'rating' => 96, 'category' => 'film-di-tendenza', 'director' => 'Joseph Kosinski', 'cast' => 'Tom Cruise', 'tags' => 'azione,dramma', 'is_featured' => false],
            ['title' => 'Everything Everywhere All at Once', 'description' => 'Una lavandaia cosmica deve salvare il multiverso.', 'year' => 2022, 'duration' => 139, 'rating' => 95, 'category' => 'film-di-tendenza', 'director' => 'Daniel Kwan', 'cast' => 'Michelle Yeoh, Ke Huy Quan', 'tags' => 'azione,commedia', 'is_featured' => true],

            // Commedie
            ['title' => 'Superbad', 'description' => 'Due migliori amici cercano di fare colpo prima del diploma.', 'year' => 2007, 'duration' => 113, 'rating' => 88, 'category' => 'commedie', 'director' => 'Greg Mottola', 'cast' => 'Michael Cera, Jonah Hill', 'tags' => 'commedia', 'is_featured' => false],
            ['title' => 'The Hangover', 'description' => 'Tre amici a Las Vegas non ricordano nulla e devono trovare l\'amico scomparso.', 'year' => 2009, 'duration' => 100, 'rating' => 79, 'category' => 'commedie', 'director' => 'Todd Phillips', 'cast' => 'Bradley Cooper, Zach Galifianakis', 'tags' => 'commedia', 'is_featured' => false],
            ['title' => 'Pulp Fiction', 'description' => 'Le vite di due killer, un pugile e due rapinatori si intrecciano.', 'year' => 1994, 'duration' => 154, 'rating' => 95, 'category' => 'commedie', 'director' => 'Quentin Tarantino', 'cast' => 'John Travolta, Uma Thurman', 'tags' => 'dramma,commedia', 'is_featured' => false],
            ['title' => 'Free Guy', 'description' => 'Un NPC di un videogioco acquisisce coscienza.', 'year' => 2021, 'duration' => 115, 'rating' => 85, 'category' => 'commedie', 'director' => 'Shawn Levy', 'cast' => 'Ryan Reynolds', 'tags' => 'commedia,azione', 'is_featured' => false],

            // Thriller
            ['title' => 'Se7en', 'description' => 'Due detective inseguono un serial killer che usa i peccati capitali.', 'year' => 1995, 'duration' => 127, 'rating' => 93, 'category' => 'thriller', 'director' => 'David Fincher', 'cast' => 'Brad Pitt, Morgan Freeman', 'tags' => 'thriller,mistero', 'is_featured' => false],
            ['title' => 'The Silence of the Lambs', 'description' => 'Un\'agente FBI deve cercare l\'aiuto di un cannibal killer.', 'year' => 1991, 'duration' => 118, 'rating' => 95, 'category' => 'thriller', 'director' => 'Jonathan Demme', 'cast' => 'Jodie Foster, Anthony Hopkins', 'tags' => 'thriller,horror', 'is_featured' => false],
            ['title' => 'Get Out', 'description' => 'Un giovane scopre un terribile segreto nella famiglia della ragazza.', 'year' => 2017, 'duration' => 104, 'rating' => 98, 'category' => 'thriller', 'director' => 'Jordan Peele', 'cast' => 'Daniel Kaluuya', 'tags' => 'thriller,horror', 'is_featured' => false],
            ['title' => 'Gone Girl', 'description' => 'Il giorno del quinto anniversario, la moglie scompare.', 'year' => 2014, 'duration' => 149, 'rating' => 87, 'category' => 'thriller', 'director' => 'David Fincher', 'cast' => 'Ben Affleck, Rosamund Pike', 'tags' => 'thriller,mistero', 'is_featured' => false],

            // Horror
            ['title' => 'The Conjuring', 'description' => 'Gli investigatori Ed e Lorraine Warren aiutano una famiglia terrorizzata.', 'year' => 2013, 'duration' => 112, 'rating' => 86, 'category' => 'horror', 'director' => 'James Wan', 'cast' => 'Vera Farmiga, Patrick Wilson', 'tags' => 'horror,thriller', 'is_featured' => false],
            ['title' => 'It', 'description' => 'Un gruppo di bambini affronta una creatura che prende forma dei loro timori.', 'year' => 2017, 'duration' => 135, 'rating' => 86, 'category' => 'horror', 'director' => 'Andy Muschietti', 'cast' => 'Jaeden Martell, Bill Skarsgård', 'tags' => 'horror,fantasy', 'is_featured' => false],
            ['title' => 'A Quiet Place', 'description' => 'Una famiglia deve vivere in silenzio per sopravvivere.', 'year' => 2018, 'duration' => 90, 'rating' => 96, 'category' => 'horror', 'director' => 'John Krasinski', 'cast' => 'John Krasinski, Emily Blunt', 'tags' => 'horror,dramma', 'is_featured' => false],

            // Sci-Fi
            ['title' => 'Interstellar', 'description' => 'Un gruppo di astronauti viaggia attraverso un wormhole.', 'year' => 2014, 'duration' => 169, 'rating' => 91, 'category' => 'sci-fi', 'director' => 'Christopher Nolan', 'cast' => 'Matthew McConaughey, Anne Hathaway', 'tags' => 'sci-fi,avventura', 'is_featured' => true],
            ['title' => 'Inception', 'description' => 'Un ladro che ruba segreti attraverso i sogni.', 'year' => 2010, 'duration' => 148, 'rating' => 92, 'category' => 'sci-fi', 'director' => 'Christopher Nolan', 'cast' => 'Leonardo DiCaprio', 'tags' => 'sci-fi,azione', 'is_featured' => true],
            ['title' => 'Blade Runner 2049', 'description' => 'Un replicante scopre un segreto che può far precipitare la società nel caos.', 'year' => 2017, 'duration' => 164, 'rating' => 88, 'category' => 'sci-fi', 'director' => 'Denis Villeneuve', 'cast' => 'Ryan Gosling, Harrison Ford', 'tags' => 'sci-fi,dramma', 'is_featured' => false],

            // Drammi
            ['title' => 'The Shawshank Redemption', 'description' => 'Un uomo condannato ingiustamente trova speranza in prigione.', 'year' => 1994, 'duration' => 142, 'rating' => 96, 'category' => 'drammi', 'director' => 'Frank Darabont', 'cast' => 'Tim Robbins, Morgan Freeman', 'tags' => 'dramma', 'is_featured' => true],
            ['title' => 'Forrest Gump', 'description' => 'La straordinaria vita di un uomo semplice attraverso la storia americana.', 'year' => 1994, 'duration' => 142, 'rating' => 93, 'category' => 'drammi', 'director' => 'Robert Zemeckis', 'cast' => 'Tom Hanks', 'tags' => 'dramma,commedia', 'is_featured' => true],
            ['title' => 'The Godfather', 'description' => 'La saga di una famiglia di mafia italoamericana.', 'year' => 1972, 'duration' => 175, 'rating' => 97, 'category' => 'drammi', 'director' => 'Francis Ford Coppola', 'cast' => 'Marlon Brando, Al Pacino', 'tags' => 'dramma,crime', 'is_featured' => true],
            ['title' => 'Joker', 'description' => 'La storia del villain di Gotham, un comico che precipita nella follia.', 'year' => 2019, 'duration' => 122, 'rating' => 88, 'category' => 'drammi', 'director' => 'Todd Phillips', 'cast' => 'Joaquin Phoenix', 'tags' => 'dramma,thriller', 'is_featured' => true],

            // Serie TV
            ['title' => 'Stranger Things', 'description' => 'Un gruppo di bambini scopre fenomeni soprannaturali.', 'year' => 2016, 'duration' => 50, 'rating' => 92, 'category' => 'serie-tv', 'director' => 'Duffer Brothers', 'cast' => 'Millie Bobby Brown, Finn Wolfhard', 'tags' => 'serie,horror', 'is_featured' => true],
            ['title' => 'Breaking Bad', 'description' => 'Un professore di chimica inizia a produrre metamfetamina.', 'year' => 2008, 'duration' => 47, 'rating' => 96, 'category' => 'serie-tv', 'director' => 'Vince Gilligan', 'cast' => 'Bryan Cranston, Aaron Paul', 'tags' => 'serie,dramma', 'is_featured' => true],
            ['title' => 'Game of Thrones', 'description' => 'Nobili famiglie lottano per il controllo dei Sette Regni.', 'year' => 2011, 'duration' => 60, 'rating' => 90, 'category' => 'serie-tv', 'director' => 'David Benioff', 'cast' => 'Emilia Clarke, Kit Harington', 'tags' => 'serie,fantasy', 'is_featured' => true],
            ['title' => 'Squid Game', 'description' => '400 giocatori partecipano a giochi mortali per un premio miliardario.', 'year' => 2021, 'duration' => 55, 'rating' => 94, 'category' => 'serie-tv', 'director' => 'Hwang Dong-hyuk', 'cast' => 'Lee Jung-jae', 'tags' => 'serie,thriller', 'is_featured' => true],
            ['title' => 'Money Heist', 'description' => 'Una banda di rapinatori alla zecca spagnola.', 'year' => 2017, 'duration' => 70, 'rating' => 92, 'category' => 'serie-tv', 'director' => 'Álex Pina', 'cast' => 'Úrsula Corberó, Álvaro Morte', 'tags' => 'serie,thriller', 'is_featured' => true],

            // Originali Netflix
            ['title' => 'Wednesday', 'description' => 'Wednesday Addams frequenta la Nevermore Academy.', 'year' => 2022, 'duration' => 45, 'rating' => 90, 'category' => 'originali-netflix', 'director' => 'Tim Burton', 'cast' => 'Jenna Ortega', 'tags' => 'serie,commedia', 'is_featured' => true],
            ['title' => 'The Gray Man', 'description' => 'Un ex agente CIA deve affrontare un esercito di assassini.', 'year' => 2022, 'duration' => 122, 'rating' => 78, 'category' => 'originali-netflix', 'director' => 'Joe Russo', 'cast' => 'Ryan Gosling, Chris Evans', 'tags' => 'azione,thriller', 'is_featured' => true],
            ['title' => 'Glass Onion', 'description' => 'Il detective Benoit Blanc indaga su un omicidio.', 'year' => 2022, 'duration' => 130, 'rating' => 86, 'category' => 'originali-netflix', 'director' => 'Rian Johnson', 'cast' => 'Daniel Craig', 'tags' => 'mistero,commedia', 'is_featured' => false],
            ['title' => 'Extraction 2', 'description' => 'Il protagonista deve salvare una famiglia da un signore della guerra.', 'year' => 2023, 'duration' => 123, 'rating' => 82, 'category' => 'originali-netflix', 'director' => 'Sam Hargrave', 'cast' => 'Chris Hemsworth', 'tags' => 'azione,thriller', 'is_featured' => true],

            // Documentari
            ['title' => 'Our Planet', 'description' => 'Un documentario sulla bellezza della natura e il cambiamento climatico.', 'year' => 2019, 'duration' => 50, 'rating' => 95, 'category' => 'documentari', 'director' => 'Alastair Fothergill', 'cast' => 'David Attenborough', 'tags' => 'documentario,natura', 'is_featured' => true],
            ['title' => 'The Last Dance', 'description' => 'La storia di Michael Jordan e i Chicago Bulls.', 'year' => 2020, 'duration' => 50, 'rating' => 94, 'category' => 'documentari', 'director' => 'Jason Hehir', 'cast' => 'Michael Jordan', 'tags' => 'documentario,sport', 'is_featured' => false],
            ['title' => 'My Octopus Teacher', 'description' => 'Un filmmaker diventa amico di un polpo.', 'year' => 2020, 'duration' => 85, 'rating' => 96, 'category' => 'documentari', 'director' => 'Pippa Ehrlich', 'cast' => 'Craig Foster', 'tags' => 'documentario,natura', 'is_featured' => false],
        ];

        // Film e serie REALI
        $moviesData = [
            // Azione
            ['title' => 'The Matrix', 'description' => 'Un hacker scopre la terribile verità sulla sua realtà e la sua missione per liberare l\'umanità.', 'year' => 1999, 'duration' => 136, 'rating' => 87, 'category' => 'azione', 'director' => 'Lana Wachowski', 'cast' => 'Keanu Reeves, Laurence Fishburne', 'tags' => 'azione,sci-fi', 'is_featured' => true],
            ['title' => 'Avengers: Endgame', 'description' => 'Gli Avengers si riuniscono per invertire i danni causati da Thanos.', 'year' => 2019, 'duration' => 181, 'rating' => 94, 'category' => 'azione', 'director' => 'Anthony Russo', 'cast' => 'Robert Downey Jr., Chris Evans', 'tags' => 'azione,avventura', 'is_featured' => true],
            ['title' => 'Mad Max: Fury Road', 'description' => 'In un futuro post-apocalittico, una donna ribelle si unisce a un guerriero.', 'year' => 2015, 'duration' => 120, 'rating' => 90, 'category' => 'azione', 'director' => 'George Miller', 'cast' => 'Tom Hardy, Charlize Theron', 'tags' => 'azione,avventura', 'is_featured' => false],
            ['title' => 'John Wick', 'description' => 'Un ex killer rientra nel mondo degli omicidi per vendicare il suo cane.', 'year' => 2014, 'duration' => 101, 'rating' => 86, 'category' => 'azione', 'director' => 'Chad Stahelski', 'cast' => 'Keanu Reeves', 'tags' => 'azione,thriller', 'is_featured' => false],
            ['title' => 'Die Hard', 'description' => 'Un poliziotto deve fermare una banda di terroristi in un grattacielo.', 'year' => 1988, 'duration' => 132, 'rating' => 85, 'category' => 'azione', 'director' => 'John McTiernan', 'cast' => 'Bruce Willis, Alan Rickman', 'tags' => 'azione,thriller', 'is_featured' => false],
            
            // Film di tendenza
            ['title' => 'Oppenheimer', 'description' => 'La storia del padre della bomba atomica J. Robert Oppenheimer.', 'year' => 2023, 'duration' => 180, 'rating' => 91, 'category' => 'film-di-tendenza', 'director' => 'Christopher Nolan', 'cast' => 'Cillian Murphy, Emily Blunt', 'tags' => 'dramma,storia', 'is_featured' => true],
            ['title' => 'Barbie', 'description' => 'La bambola più famosa affronta un\'avventura nel mondo reale.', 'year' => 2023, 'duration' => 114, 'rating' => 88, 'category' => 'film-di-tendenza', 'director' => 'Greta Gerwig', 'cast' => 'Margot Robbie, Ryan Gosling', 'tags' => 'commedia,avventura', 'is_featured' => true],
            ['title' => 'Dune', 'description' => 'Un giovane principe deve controllare la spezia più preziosa dell\'universo.', 'year' => 2021, 'duration' => 155, 'rating' => 89, 'category' => 'film-di-tendenza', 'director' => 'Denis Villeneuve', 'cast' => 'Timothée Chalamet, Zendaya', 'tags' => 'sci-fi,avventura', 'is_featured' => true],
            ['title' => 'Top Gun: Maverick', 'description' => 'Il leggendario pilota Maverick addestra una nuova generazione di piloti.', 'year' => 2022, 'duration' => 131, 'rating' => 96, 'category' => 'film-di-tendenza', 'director' => 'Joseph Kosinski', 'cast' => 'Tom Cruise', 'tags' => 'azione,dramma', 'is_featured' => false],
            ['title' => 'Everything Everywhere All at Once', 'description' => 'Una lavandaia cosmica deve salvare il multiverso.', 'year' => 2022, 'duration' => 139, 'rating' => 95, 'category' => 'film-di-tendenza', 'director' => 'Daniel Kwan', 'cast' => 'Michelle Yeoh, Ke Huy Quan', 'tags' => 'azione,commedia', 'is_featured' => true],

            // Commedie
            ['title' => 'Superbad', 'description' => 'Due migliori amici cercano di fare colpo prima del diploma.', 'year' => 2007, 'duration' => 113, 'rating' => 88, 'category' => 'commedie', 'director' => 'Greg Mottola', 'cast' => 'Michael Cera, Jonah Hill', 'tags' => 'commedia', 'is_featured' => false],
            ['title' => 'The Hangover', 'description' => 'Tre amici a Las Vegas non ricordano nulla e devono trovare l\'amico scomparso.', 'year' => 2009, 'duration' => 100, 'rating' => 79, 'category' => 'commedie', 'director' => 'Todd Phillips', 'cast' => 'Bradley Cooper, Zach Galifianakis', 'tags' => 'commedia', 'is_featured' => false],
            ['title' => 'Pulp Fiction', 'description' => 'Le vite di due killer, un pugile e due rapinatori si intrecciano.', 'year' => 1994, 'duration' => 154, 'rating' => 95, 'category' => 'commedie', 'director' => 'Quentin Tarantino', 'cast' => 'John Travolta, Uma Thurman', 'tags' => 'dramma,commedia', 'is_featured' => false],
            ['title' => 'Free Guy', 'description' => 'Un NPC di un videogioco acquisisce coscienza.', 'year' => 2021, 'duration' => 115, 'rating' => 85, 'category' => 'commedie', 'director' => 'Shawn Levy', 'cast' => 'Ryan Reynolds', 'tags' => 'commedia,azione', 'is_featured' => false],

            // Thriller
            ['title' => 'Se7en', 'description' => 'Due detective inseguono un serial killer che usa i peccati capitali.', 'year' => 1995, 'duration' => 127, 'rating' => 93, 'category' => 'thriller', 'director' => 'David Fincher', 'cast' => 'Brad Pitt, Morgan Freeman', 'tags' => 'thriller,mistero', 'is_featured' => false],
            ['title' => 'The Silence of the Lambs', 'description' => 'Un\'agente FBI deve cercare l\'aiuto di un cannibal killer.', 'year' => 1991, 'duration' => 118, 'rating' => 95, 'category' => 'thriller', 'director' => 'Jonathan Demme', 'cast' => 'Jodie Foster, Anthony Hopkins', 'tags' => 'thriller,horror', 'is_featured' => false],
            ['title' => 'Get Out', 'description' => 'Un giovane scopre un terribile segreto nella famiglia della ragazza.', 'year' => 2017, 'duration' => 104, 'rating' => 98, 'category' => 'thriller', 'director' => 'Jordan Peele', 'cast' => 'Daniel Kaluuya', 'tags' => 'thriller,horror', 'is_featured' => false],
            ['title' => 'Gone Girl', 'description' => 'Il giorno del quinto anniversario, la moglie scompare.', 'year' => 2014, 'duration' => 149, 'rating' => 87, 'category' => 'thriller', 'director' => 'David Fincher', 'cast' => 'Ben Affleck, Rosamund Pike', 'tags' => 'thriller,mistero', 'is_featured' => false],

            // Horror
            ['title' => 'The Conjuring', 'description' => 'Gli investigatori Ed e Lorraine Warren aiutano una famiglia terrorizzata.', 'year' => 2013, 'duration' => 112, 'rating' => 86, 'category' => 'horror', 'director' => 'James Wan', 'cast' => 'Vera Farmiga, Patrick Wilson', 'tags' => 'horror,thriller', 'is_featured' => false],
            ['title' => 'It', 'description' => 'Un gruppo di bambini affronta una creatura che prende forma dei loro timori.', 'year' => 2017, 'duration' => 135, 'rating' => 86, 'category' => 'horror', 'director' => 'Andy Muschietti', 'cast' => 'Jaeden Martell, Bill Skarsgård', 'tags' => 'horror,fantasy', 'is_featured' => false],
            ['title' => 'A Quiet Place', 'description' => 'Una famiglia deve vivere in silenzio per sopravvivere.', 'year' => 2018, 'duration' => 90, 'rating' => 96, 'category' => 'horror', 'director' => 'John Krasinski', 'cast' => 'John Krasinski, Emily Blunt', 'tags' => 'horror,dramma', 'is_featured' => false],

            // Sci-Fi
            ['title' => 'Interstellar', 'description' => 'Un gruppo di astronauti viaggia attraverso un wormhole.', 'year' => 2014, 'duration' => 169, 'rating' => 91, 'category' => 'sci-fi', 'director' => 'Christopher Nolan', 'cast' => 'Matthew McConaughey, Anne Hathaway', 'tags' => 'sci-fi,avventura', 'is_featured' => true],
            ['title' => 'Inception', 'description' => 'Un ladro che ruba segreti attraverso i sogni.', 'year' => 2010, 'duration' => 148, 'rating' => 92, 'category' => 'sci-fi', 'director' => 'Christopher Nolan', 'cast' => 'Leonardo DiCaprio', 'tags' => 'sci-fi,azione', 'is_featured' => true],
            ['title' => 'Blade Runner 2049', 'description' => 'Un replicante scopre un segreto che può far precipitare la società nel caos.', 'year' => 2017, 'duration' => 164, 'rating' => 88, 'category' => 'sci-fi', 'director' => 'Denis Villeneuve', 'cast' => 'Ryan Gosling, Harrison Ford', 'tags' => 'sci-fi,dramma', 'is_featured' => false],

            // Drammi
            ['title' => 'The Shawshank Redemption', 'description' => 'Un uomo condannato ingiustamente trova speranza in prigione.', 'year' => 1994, 'duration' => 142, 'rating' => 96, 'category' => 'drammi', 'director' => 'Frank Darabont', 'cast' => 'Tim Robbins, Morgan Freeman', 'tags' => 'dramma', 'is_featured' => true],
            ['title' => 'Forrest Gump', 'description' => 'La straordinaria vita di un uomo semplice attraverso la storia americana.', 'year' => 1994, 'duration' => 142, 'rating' => 93, 'category' => 'drammi', 'director' => 'Robert Zemeckis', 'cast' => 'Tom Hanks', 'tags' => 'dramma,commedia', 'is_featured' => true],
            ['title' => 'The Godfather', 'description' => 'La saga di una famiglia di mafia italoamericana.', 'year' => 1972, 'duration' => 175, 'rating' => 97, 'category' => 'drammi', 'director' => 'Francis Ford Coppola', 'cast' => 'Marlon Brando, Al Pacino', 'tags' => 'dramma,crime', 'is_featured' => true],
            ['title' => 'Joker', 'description' => 'La storia del villain di Gotham, un comico che precipita nella follia.', 'year' => 2019, 'duration' => 122, 'rating' => 88, 'category' => 'drammi', 'director' => 'Todd Phillips', 'cast' => 'Joaquin Phoenix', 'tags' => 'dramma,thriller', 'is_featured' => true],

            // Serie TV
            ['title' => 'Stranger Things', 'description' => 'Un gruppo di bambini scopre fenomeni soprannaturali.', 'year' => 2016, 'duration' => 50, 'rating' => 92, 'category' => 'serie-tv', 'director' => 'Duffer Brothers', 'cast' => 'Millie Bobby Brown, Finn Wolfhard', 'tags' => 'serie,horror', 'is_featured' => true],
            ['title' => 'Breaking Bad', 'description' => 'Un professore di chimica inizia a produrre metamfetamina.', 'year' => 2008, 'duration' => 47, 'rating' => 96, 'category' => 'serie-tv', 'director' => 'Vince Gilligan', 'cast' => 'Bryan Cranston, Aaron Paul', 'tags' => 'serie,dramma', 'is_featured' => true],
            ['title' => 'Game of Thrones', 'description' => 'Nobili famiglie lottano per il controllo dei Sette Regni.', 'year' => 2011, 'duration' => 60, 'rating' => 90, 'category' => 'serie-tv', 'director' => 'David Benioff', 'cast' => 'Emilia Clarke, Kit Harington', 'tags' => 'serie,fantasy', 'is_featured' => true],
            ['title' => 'Squid Game', 'description' => '400 giocatori partecipano a giochi mortali per un premio miliardario.', 'year' => 2021, 'duration' => 55, 'rating' => 94, 'category' => 'serie-tv', 'director' => 'Hwang Dong-hyuk', 'cast' => 'Lee Jung-jae', 'tags' => 'serie,thriller', 'is_featured' => true],
            ['title' => 'Money Heist', 'description' => 'Una banda di rapinatori alla zecca spagnola.', 'year' => 2017, 'duration' => 70, 'rating' => 92, 'category' => 'serie-tv', 'director' => 'Álex Pina', 'cast' => 'Úrsula Corberó, Álvaro Morte', 'tags' => 'serie,thriller', 'is_featured' => true],

            // Originali Netflix
            ['title' => 'Wednesday', 'description' => 'Wednesday Addams frequenta la Nevermore Academy.', 'year' => 2022, 'duration' => 45, 'rating' => 90, 'category' => 'originali-netflix', 'director' => 'Tim Burton', 'cast' => 'Jenna Ortega', 'tags' => 'serie,commedia', 'is_featured' => true],
            ['title' => 'The Gray Man', 'description' => 'Un ex agente CIA deve affrontare un esercito di assassini.', 'year' => 2022, 'duration' => 122, 'rating' => 78, 'category' => 'originali-netflix', 'director' => 'Joe Russo', 'cast' => 'Ryan Gosling, Chris Evans', 'tags' => 'azione,thriller', 'is_featured' => true],
            ['title' => 'Glass Onion', 'description' => 'Il detective Benoit Blanc indaga su un omicidio.', 'year' => 2022, 'duration' => 130, 'rating' => 86, 'category' => 'originali-netflix', 'director' => 'Rian Johnson', 'cast' => 'Daniel Craig', 'tags' => 'mistero,commedia', 'is_featured' => false],
            ['title' => 'Extraction 2', 'description' => 'Il protagonista deve salvare una famiglia da un signore della guerra.', 'year' => 2023, 'duration' => 123, 'rating' => 82, 'category' => 'originali-netflix', 'director' => 'Sam Hargrave', 'cast' => 'Chris Hemsworth', 'tags' => 'azione,thriller', 'is_featured' => true],

            // Documentari
            ['title' => 'Our Planet', 'description' => 'Un documentario sulla bellezza della natura e il cambiamento climatico.', 'year' => 2019, 'duration' => 50, 'rating' => 95, 'category' => 'documentari', 'director' => 'Alastair Fothergill', 'cast' => 'David Attenborough', 'tags' => 'documentario,natura', 'is_featured' => true],
            ['title' => 'The Last Dance', 'description' => 'La storia di Michael Jordan e i Chicago Bulls.', 'year' => 2020, 'duration' => 50, 'rating' => 94, 'category' => 'documentari', 'director' => 'Jason Hehir', 'cast' => 'Michael Jordan', 'tags' => 'documentario,sport', 'is_featured' => false],
            ['title' => 'My Octopus Teacher', 'description' => 'Un filmmaker diventa amico di un polpo.', 'year' => 2020, 'duration' => 85, 'rating' => 96, 'category' => 'documentari', 'director' => 'Pippa Ehrlich', 'cast' => 'Craig Foster', 'tags' => 'documentario,natura', 'is_featured' => false],
        ];

        // Pulisci film e categorie esistenti
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Movie::truncate();
        Category::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Crea categorie
        $categoryMap = [];
        foreach ($categories as $cat) {
            $category = Category::create([
                'name' => $cat['name'],
                'slug' => $cat['slug'],
            ]);
            $categoryMap[$cat['slug']] = $category->id;
        }

        // Inserisci i film reali
        foreach ($moviesData as $movie) {
            $categorySlug = $movie['category'];
            $categoryId = $categoryMap[$categorySlug] ?? $categoryMap['film-di-tendenza'];
            $videoUrl = $videoUrls[array_rand($videoUrls)];
            
            // Estrai solo l'anno dall'anno fornito (handle stringhe come "2019-2020")
            $year = is_numeric($movie['year']) ? (int) $movie['year'] : (int) substr($movie['year'], 0, 4);

            Movie::create([
                'title' => $movie['title'],
                'description' => $movie['description'],
                'thumbnail' => 'https://picsum.photos/seed/' . md5($movie['title']) . '/400/600',
                'video_url' => $videoUrl,
                'slug' => Str::slug($movie['title'] . '-' . $year . '-' . uniqid()),
                'category_id' => $categoryId,
                'is_featured' => $movie['is_featured'],
                'year' => $year,
                'duration' => $movie['duration'],
                'rating' => $movie['rating'],
                'director' => $movie['director'],
                'cast' => $movie['cast'],
                'tags' => $movie['tags'],
                'status' => 'publish',
            ]);
        }
    }
}
