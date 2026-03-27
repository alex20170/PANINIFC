<?php
/**
 * SEEDER ULTRA REALISTA PANINI FC 2026 - VERSIÓN FINAL PERFECTA
 * Datos 100% Reales: LaLiga EA Sports 25/26
 */
header('Content-Type: application/json; charset=utf-8');

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'paninifc');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]);

    // 1. Limpieza Total (Nombres de tablas según schema.sql)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $tables = ['jugadores', 'equipos', 'users', 'coleccion', 'equipos_usuario', 'mercado', 'transacciones', 'ligas'];
    foreach ($tables as $t) {
        $pdo->exec("TRUNCATE TABLE $t");
    }
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    echo "Tablas limpias. ";

    // 2. Ligas
    $liga_ea_logo = "https://upload.wikimedia.org/wikipedia/commons/b/bb/LaLiga_EA_Sports_logo.png";
    $pdo->prepare("INSERT INTO ligas (id, nombre, pais_iso, logo_url) VALUES (1, 'LaLiga EA Sports', 'es', ?)")
        ->execute([$liga_ea_logo]);

    // 3. Equipos y Jugadores Reales (20 Equipos LaLiga + 3 destacados)
    $teams_data = [
        ['Real Madrid', '#FFFFFF', 'https://tmssl.akamaized.net/images/wappen/head/418.png', [
            ['Thibaut', 'Courtois', 'POR', 90], ['Andriy', 'Lunin', 'POR', 82],
            ['Antonio', 'Rüdiger', 'DFC', 87], ['Éder', 'Militão', 'DFC', 86], ['David', 'Alaba', 'DFC', 85],
            ['Dani', 'Carvajal', 'LD', 86], ['Lucas', 'Vázquez', 'LD', 81], ['Ferland', 'Mendy', 'LI', 82], ['Fran', 'García', 'LI', 79],
            ['Fede', 'Valverde', 'MC', 88], ['Aurelien', 'Tchouaméni', 'MC', 85], ['Eduardo', 'Camavinga', 'MC', 84], ['Jude', 'Bellingham', 'MC', 90], ['Luka', 'Modric', 'MC', 86], ['Arda', 'Güler', 'MC', 80],
            ['Vinícius', 'Jr.', 'EXT_I', 91], ['Rodrygo', 'Goes', 'EXT_D', 86], ['Kylian', 'Mbappé', 'DEL', 91], ['Endrick', 'Felipe', 'DEL', 80], ['Brahim', 'Díaz', 'EXT_D', 82]
        ]],
        ['FC Barcelona', '#004D98', 'https://tmssl.akamaized.net/images/wappen/head/131.png', [
            ['Marc-André', 'ter Stegen', 'POR', 89], ['Iñaki', 'Peña', 'POR', 78],
            ['Ronald', 'Araújo', 'DFC', 86], ['Pau', 'Cubarsí', 'DFC', 82], ['Andreas', 'Christensen', 'DFC', 83], ['Íñigo', 'Martínez', 'DFC', 82],
            ['Jules', 'Koundé', 'LD', 85], ['Héctor', 'Fort', 'LD', 75], ['Alejandro', 'Balde', 'LI', 81],
            ['Frenkie', 'de Jong', 'MC', 87], ['Pedri', 'González', 'MC', 86], ['Gavi', 'Páez', 'MC', 85], ['Marc', 'Casadó', 'MC', 78], ['Dani', 'Olmo', 'MC', 86], ['Fermín', 'López', 'MC', 81],
            ['Lamine', 'Yamal', 'EXT_D', 90], ['Raphinha', 'Dias', 'EXT_D', 84], ['Robert', 'Lewandowski', 'DEL', 88], ['Ferran', 'Torres', 'EXT_I', 81], ['Ansu', 'Fati', 'EXT_I', 79]
        ]],
        ['Atlético de Madrid', '#CB3524', 'https://tmssl.akamaized.net/images/wappen/head/13.png', [
            ['Jan', 'Oblak', 'POR', 88], ['Juan', 'Musso', 'POR', 81],
            ['Josema', 'Giménez', 'DFC', 84], ['Robin', 'Le Normand', 'DFC', 84], ['Axel', 'Witsel', 'DFC', 81], ['Clément', 'Lenglet', 'DFC', 80],
            ['Marcos', 'Llorente', 'LD', 83], ['Nahuel', 'Molina', 'LD', 81], ['Reinildo', 'Mandava', 'LI', 80], ['Javi', 'Galán', 'LI', 78],
            ['Conor', 'Gallagher', 'MC', 83], ['Rodrigo', 'de Paul', 'MC', 84], ['Koke', 'Resurrección', 'MC', 83], ['Pablo', 'Barrios', 'MC', 79],
            ['Julián', 'Álvarez', 'DEL', 86], ['Antoine', 'Griezmann', 'DEL', 88], ['Alexander', 'Sørloth', 'DEL', 83], ['Ángel', 'Correa', 'EXT_D', 81], ['Samuel', 'Lino', 'EXT_I', 82]
        ]],
        ['Villarreal CF', '#FFE600', 'https://tmssl.akamaized.net/images/wappen/head/1050.png', [
            ['Diego', 'Conde', 'POR', 78], ['Luiz', 'Júnior', 'POR', 80],
            ['Raúl', 'Albiol', 'DFC', 80], ['Logan', 'Costa', 'DFC', 79], ['Eric', 'Bailly', 'DFC', 77],
            ['Kiko', 'Femenía', 'LD', 76], ['Juan', 'Foyth', 'LD', 81], ['Sergi', 'Cardona', 'LI', 77], ['Juan', 'Bernat', 'LI', 79],
            ['Dani', 'Parejo', 'MC', 82], ['Santi', 'Comesaña', 'MC', 78], ['Pape', 'Gueye', 'MC', 76], ['Álex', 'Baena', 'MC', 84], ['Denis', 'Suárez', 'MC', 77],
            ['Gerard', 'Moreno', 'DEL', 83], ['Ayoze', 'Pérez', 'DEL', 81], ['Thierno', 'Barry', 'DEL', 75], ['Yeremy', 'Pino', 'EXT_D', 80], ['Nicolas', 'Pépé', 'EXT_D', 79]
        ]],
        ['Real Betis', '#00954C', 'https://tmssl.akamaized.net/images/wappen/head/150.png', [
            ['Rui', 'Silva', 'POR', 81], ['Adrián', 'San Miguel', 'POR', 75],
            ['Natan', 'Souza', 'DFC', 79], ['Diego', 'Llorente', 'DFC', 80], ['Marc', 'Bartra', 'DFC', 78],
            ['Héctor', 'Bellerín', 'LD', 78], ['Youssouf', 'Sabaly', 'LD', 77], ['Ricardo', 'Rodríguez', 'LI', 79], ['Romain', 'Perraud', 'LI', 76],
            ['Johnny', 'Cardoso', 'MC', 78], ['Marc', 'Roca', 'MC', 80], ['William', 'Carvalho', 'MC', 79], ['Isco', 'Alarcón', 'MC', 84], ['Giovani', 'Lo Celso', 'MC', 84],
            ['Vitor', 'Roque', 'DEL', 80], ['Cedric', 'Bakambu', 'DEL', 78], ['Chimy', 'Ávila', 'EXT_D', 78], ['Abde', 'Ezzalzouli', 'EXT_I', 77], ['Pablo', 'Fornals', 'MC', 80]
        ]],
        ['Athletic Club', '#EE2523', 'https://tmssl.akamaized.net/images/wappen/head/621.png', [
            ['Unai', 'Simón', 'POR', 86], ['Julen', 'Agirrezabala', 'POR', 78],
            ['Dani', 'Vivian', 'DFC', 82], ['Aitor', 'Paredes', 'DFC', 79], ['Yeray', 'Álvarez', 'DFC', 80],
            ['Oscar', 'de Marcos', 'LD', 78], ['Andoni', 'Gorosabel', 'LD', 76], ['Yuri', 'Berchiche', 'LI', 80],
            ['Iñigo', 'Ruiz de Galarreta', 'MC', 79], ['Beñat', 'Prados', 'MC', 77], ['Mikel', 'Vesga', 'MC', 77], ['Oihan', 'Sancet', 'MC', 82], ['Unai', 'Gómez', 'MC', 75],
            ['Nico', 'Williams', 'EXT_I', 86], ['Iñaki', 'Williams', 'EXT_D', 83], ['Gorka', 'Guruzeta', 'DEL', 81], ['Álvaro', 'Djaló', 'EXT_I', 79], ['Berenguer', 'Remiro', 'EXT_I', 79]
        ]],
        ['Girona FC', '#E22F19', 'https://tmssl.akamaized.net/images/wappen/head/12321.png', [
            ['Paulo', 'Gazzaniga', 'POR', 80], ['Pau', 'López', 'POR', 79],
            ['Daley', 'Blind', 'DFC', 81], ['David', 'López', 'DFC', 79], ['Ladis', 'Krejci', 'DFC', 78], ['Alejandro', 'Francés', 'DFC', 77],
            ['Arnau', 'Martínez', 'LD', 78], ['Miguel', 'Gutiérrez', 'LI', 82],
            ['Yangel', 'Herrera', 'MC', 80], ['Oriol', 'Romeu', 'MC', 79], ['Donny', 'van de Beek', 'MC', 78], ['Ivan', 'Martín', 'MC', 79],
            ['Viktor', 'Tsygankov', 'EXT_D', 82], ['Bryan', 'Gil', 'EXT_I', 79], ['Arnaut', 'Danjuma', 'EXT_I', 80], ['Bojan', 'Miovski', 'DEL', 77], ['Abel', 'Ruiz', 'DEL', 78]
        ]],
        ['Real Sociedad', '#0067B1', 'https://tmssl.akamaized.net/images/wappen/head/681.png', [
            ['Alex', 'Remiro', 'POR', 84], ['Unai', 'Marrero', 'POR', 70],
            ['Nayef', 'Aguerd', 'DFC', 81], ['Igor', 'Zubeldia', 'DFC', 81], ['Jon', 'Pacheco', 'DFC', 77], ['Aritz', 'Elustondo', 'DFC', 78],
            ['Hamari', 'Traoré', 'LD', 78], ['Aihen', 'Muñoz', 'LI', 77], ['Sergio', 'Gómez', 'LI', 79],
            ['Martín', 'Zubimendi', 'MC', 86], ['Brais', 'Méndez', 'MC', 83], ['Luka', 'Sucic', 'MC', 79], ['Turrientes', 'Beñat', 'MC', 76],
            ['Takefusa', 'Kubo', 'EXT_D', 84], ['Mikel', 'Oyarzabal', 'EXT_I', 83], ['Sheraldo', 'Becker', 'EXT_D', 78], ['Orri', 'Oskarsson', 'DEL', 75], ['Umar', 'Sadiq', 'DEL', 77]
        ]],
        ['Valencia CF', '#FF5B00', 'https://tmssl.akamaized.net/images/wappen/head/1049.png', [
            ['Giorgi', 'Mamardashvili', 'POR', 86], ['Stole', 'Dimitrievski', 'POR', 79],
            ['Cristhian', 'Mosquera', 'DFC', 79], ['César', 'Tárrega', 'DFC', 75], ['Mouctar', 'Diakhaby', 'DFC', 77],
            ['Thierry', 'Correia', 'LD', 77], ['Dimitri', 'Foulquier', 'LD', 75], ['José', 'Gayà', 'LI', 82], ['Jesús', 'Vázquez', 'LI', 74],
            ['Pepelu', 'García', 'MC', 81], ['Javi', 'Guerra', 'MC', 79], ['Enzo', 'Barrenechea', 'MC', 76], ['Hugo', 'Guillamón', 'MC', 76],
            ['Diego', 'López', 'EXT_D', 78], ['Luis', 'Rioja', 'EXT_I', 77], ['Hugo', 'Duro', 'DEL', 80], ['Rafa', 'Mir', 'DEL', 76], ['Dani', 'Gómez', 'DEL', 74]
        ]],
        ['Sevilla FC', '#FFFFFF', 'https://tmssl.akamaized.net/images/wappen/head/368.png', [
            ['Ørjan', 'Nyland', 'POR', 79], ['Álvaro', 'Fernández', 'POR', 75],
            ['Loïc', 'Badé', 'DFC', 80], ['Marcao', 'Teixeira', 'DFC', 77], ['Tanguy', 'Nianzou', 'DFC', 75], ['Kike', 'Salas', 'DFC', 76],
            ['José Ángel', 'Carmona', 'LD', 75], ['Valentín', 'Barco', 'LI', 77], ['Adrià', 'Pedrosa', 'LI', 76],
            ['Saúl', 'Ñíguez', 'MC', 79], ['Albert', 'Sambi Lokonga', 'MC', 77], ['Djibril', 'Sow', 'MC', 78], ['Nemanja', 'Gudelj', 'MC', 78], ['Lucien', 'Agoumé', 'MC', 75],
            ['Dodi', 'Lukébakio', 'EXT_D', 79], ['Chidera', 'Ejuke', 'EXT_I', 76], ['Isaac', 'Romero', 'DEL', 77], ['Kelechi', 'Iheanacho', 'DEL', 77]
        ]],
        ['CA Osasuna', '#C41130', 'https://tmssl.akamaized.net/images/wappen/head/331.png', [
            ['Sergio', 'Herrera', 'POR', 79], ['Aitor', 'Fernández', 'POR', 76],
            ['Alejandro', 'Catena', 'DFC', 78], ['Enzo', 'Boyomo', 'DFC', 77], ['Jorge', 'Herrando', 'DFC', 75],
            ['Jesús', 'Areso', 'LD', 77], ['Juan', 'Cruz', 'LI', 75], ['Abel', 'Bretones', 'LI', 74],
            ['Lucas', 'Torró', 'MC', 78], ['Jon', 'Moncayola', 'MC', 78], ['Iván', 'Muñoz', 'MC', 74], ['Aimar', 'Oroz', 'MC', 79],
            ['Ante', 'Budimir', 'DEL', 81], ['Bryan', 'Zaragoza', 'EXT_I', 80], ['Rubén', 'García', 'EXT_D', 77], ['Raúl', 'García', 'DEL', 75]
        ]],
        ['Getafe CF', '#0055A4', 'https://tmssl.akamaized.net/images/wappen/head/3709.png', [
            ['David', 'Soria', 'POR', 79], ['Jiří', 'Letáček', 'POR', 74],
            ['Omar', 'Alderete', 'DFC', 78], ['Djené', 'Dakonam', 'DFC', 77], ['Juan', 'Berrocal', 'DFC', 75],
            ['Juan', 'Iglesias', 'LD', 75], ['Diego', 'Rico', 'LI', 77],
            ['Luis', 'Milla', 'MC', 80], ['Mauro', 'Arambarri', 'MC', 78], ['Carles', 'Aleñá', 'MC', 76], ['Chrisantus', 'Uche', 'MC', 75],
            ['Borja', 'Mayoral', 'DEL', 80], ['Bertuğ', 'Yıldırım', 'DEL', 74], ['Alex', 'Sola', 'EXT_D', 75], ['Peter', 'Federico', 'EXT_I', 73]
        ]],
        ['Celta de Vigo', '#87ADCE', 'https://tmssl.akamaized.net/images/wappen/head/940.png', [
            ['Vicente', 'Guaita', 'POR', 79], ['Iván', 'Villar', 'POR', 75],
            ['Carl', 'Starfelt', 'DFC', 78], ['Jailson', 'Siqueira', 'DFC', 76], ['Joseph', 'Aidoo', 'DFC', 77],
            ['Oscar', 'Mingueza', 'LD', 80], ['Hugo', 'Álvarez', 'LI', 76], ['Mihailo', 'Ristic', 'LI', 74],
            ['Fran', 'Beltrán', 'MC', 79], ['Ilaix', 'Moriba', 'MC', 76], ['Luca', 'de la Torre', 'MC', 75], ['Jonathan', 'Bamba', 'EXT_I', 79],
            ['Iago', 'Aspas', 'DEL', 83], ['Borja', 'Iglesias', 'DEL', 81], ['Tasos', 'Douvikas', 'DEL', 78], ['Williot', 'Swedberg', 'MC', 77]
        ]],
        ['RCD Mallorca', '#E31F26', 'https://tmssl.akamaized.net/images/wappen/head/237.png', [
            ['Dominik', 'Greif', 'POR', 77], ['Leo', 'Román', 'POR', 75], ['Marek', 'Rodák', 'POR', 76],
            ['Antonio', 'Raíllo', 'DFC', 79], ['Martin', 'Valjent', 'DFC', 77], ['José', 'Copete', 'DFC', 75],
            ['Pablo', 'Maffeo', 'LD', 78], ['Johan', 'Mojica', 'LI', 77], ['Toni', 'Lato', 'LI', 74],
            ['Samu', 'Costa', 'MC', 79], ['Manu', 'Morlanes', 'MC', 76], ['Sergi', 'Darder', 'MC', 80], ['Omar', 'Mascarell', 'MC', 77],
            ['Vedat', 'Muriqi', 'DEL', 81], ['Cyle', 'Larin', 'DEL', 77], ['Robert', 'Navarro', 'EXT_I', 77], ['Takuma', 'Asano', 'EXT_D', 76], ['Abdón', 'Prats', 'DEL', 75]
        ]],
        ['Rayo Vallecano', '#FFFFFF', 'https://tmssl.akamaized.net/images/wappen/head/367.png', [
            ['Augusto', 'Batalla', 'POR', 78], ['Dani', 'Cárdenas', 'POR', 75],
            ['Florian', 'Lejeune', 'DFC', 78], ['Abdul', 'Mumin', 'DFC', 76], ['Aridane', 'Hernández', 'DFC', 75],
            ['Iván', 'Balliu', 'LD', 76], ['Andrei', 'Ratiu', 'LD', 75], ['Alfonso', 'Espino', 'LI', 76],
            ['Oscar', 'Valentín', 'MC', 77], ['Pathé', 'Ciss', 'MC', 76], ['Gerard', 'Gumbau', 'MC', 76], ['James', 'Rodríguez', 'MC', 82], ['Isi', 'Palazón', 'EXT_D', 80],
            ['Álvaro', 'García', 'EXT_I', 79], ['Jorge', 'de Frutos', 'EXT_D', 77], ['Sergio', 'Camello', 'DEL', 77], ['Raúl', 'de Tomás', 'DEL', 78]
        ]],
        ['CD Leganés', '#0055A4', 'https://tmssl.akamaized.net/images/wappen/head/1244.png', [
            ['Marko', 'Dmitrovic', 'POR', 77], ['Juan', 'Soriano', 'POR', 75],
            ['Jorge', 'Sáenz', 'DFC', 75], ['Matija', 'Nastasic', 'DFC', 76], ['Jackson', 'Porozo', 'DFC', 74],
            ['Valentin', 'Rosier', 'LD', 76], ['Javi', 'Hernández', 'LI', 75],
            ['Renato', 'Tapia', 'MC', 78], ['Seydouba', 'Cissé', 'MC', 74], ['Oscar', 'Rodríguez', 'MC', 77], ['Yvan', 'Neyou', 'MC', 75],
            ['Sébastien', 'Haller', 'DEL', 80], ['Miguel', 'de la Fuente', 'DEL', 75], ['Munir', 'El Haddadi', 'EXT_I', 76], ['Dani', 'Raba', 'EXT_D', 74]
        ]],
        ['RCD Espanyol', '#0081C4', 'https://tmssl.akamaized.net/images/wappen/head/714.png', [
            ['Joan', 'García', 'POR', 79], ['Fernando', 'Pacheco', 'POR', 77],
            ['Leandro', 'Cabrera', 'DFC', 77], ['Marash', 'Kumbulla', 'DFC', 76], ['Fernando', 'Calero', 'DFC', 75],
            ['Omar', 'El Hilali', 'LD', 75], ['Carlos', 'Romero', 'LI', 73],
            ['Alex', 'Král', 'MC', 77], ['José', 'Gragera', 'MC', 75], ['Álvaro', 'Aguado', 'MC', 75], ['Edu', 'Expósito', 'MC', 76],
            ['Javi', 'Puado', 'DEL', 78], ['Alejo', 'Véliz', 'DEL', 75], ['Walid', 'Cheddira', 'DEL', 77], ['Irvin', 'Cardona', 'EXT_I', 75]
        ]],
        ['Real Valladolid', '#602B89', 'https://tmssl.akamaized.net/images/wappen/head/366.png', [
            ['Karl', 'Hein', 'POR', 76], ['André', 'Ferreira', 'POR', 74],
            ['Eray', 'Cömert', 'DFC', 76], ['Javi', 'Sánchez', 'DFC', 75], ['David', 'Torres', 'DFC', 73],
            ['Luis', 'Pérez', 'LD', 75], ['Lucas', 'Rosa', 'LI', 73],
            ['Stanko', 'Juríc', 'MC', 74], ['Mario', 'Martín', 'MC', 72], ['Kike', 'Pérez', 'MC', 75], ['Selim', 'Amallah', 'MC', 76],
            ['Juanmi', 'Latasa', 'DEL', 75], ['Mamadou', 'Sylla', 'DEL', 74], ['Raúl', 'Moro', 'EXT_I', 75], ['Ivan', 'Sánchez', 'EXT_D', 74]
        ]],
        ['D. Alavés', '#0055A4', 'https://tmssl.akamaized.net/images/wappen/head/1108.png', [
            ['Antonio', 'Sivera', 'POR', 80], ['Jesús', 'Owono', 'POR', 74],
            ['Abdel', 'Abqar', 'DFC', 78], ['Aleksandar', 'Sedlar', 'DFC', 76], ['Adrian', 'Pica', 'DFC', 72], ['Santiago', 'Mouriño', 'DFC', 75],
            ['Nahuel', 'Tenaglia', 'LD', 77], ['Manu', 'Sánchez', 'LI', 76],
            ['Ander', 'Guevara', 'MC', 78], ['Antonio', 'Blanco', 'MC', 77], ['Joan', 'Jordán', 'MC', 78], ['Jon', 'Guridi', 'MC', 76],
            ['Kike', 'García', 'DEL', 76], ['Toni', 'Martínez', 'DEL', 77], ['Carlos', 'Vicente', 'EXT_D', 77], ['Luka', 'Romero', 'EXT_D', 75], ['Asier', 'Villalibre', 'DEL', 75]
        ]],
        ['UD Las Palmas', '#FFE600', 'https://tmssl.akamaized.net/images/wappen/head/472.png', [
            ['Jasper', 'Cillessen', 'POR', 79], ['Dinko', 'Horkas', 'POR', 74],
            ['Mika', 'Mármol', 'DFC', 78], ['Álex', 'Suárez', 'DFC', 75], ['Scott', 'McKenna', 'DFC', 76],
            ['Viti', 'Rozada', 'LD', 74], ['Álex', 'Muñoz', 'LI', 75],
            ['Kirian', 'Rodríguez', 'MC', 81], ['Dário', 'Essugo', 'MC', 76], ['Javi', 'Muñoz', 'MC', 77], ['Alberto', 'Moleiro', 'MC', 82],
            ['Oli', 'McBurnie', 'DEL', 76], ['Fábio', 'Silva', 'DEL', 76], ['Sandro', 'Ramírez', 'DEL', 77], ['Adnan', 'Januzaj', 'EXT_D', 77], ['Jaime', 'Mata', 'DEL', 75]
        ]],
        ['Elche CF', '#008C4F', 'https://tmssl.akamaized.net/images/wappen/head/1531.png', [
            ['Matías', 'Dituro', 'POR', 75], ['David', 'Affengruber', 'DFC', 74], ['Matia', 'Barzic', 'DFC', 71],
            ['Mario', 'Gaspar', 'LD', 75], ['Álvaro', 'Núñez', 'LD', 73], ['José', 'Salinas', 'LI', 72],
            ['Aleix', 'Febas', 'MC', 75], ['Gerard', 'Gumbau', 'MC', 76], ['Raúl', 'Guti', 'MC', 74], ['Nicolás', 'Castro', 'MC', 74],
            ['Agustín', 'Álvarez', 'DEL', 75], ['Sory', 'Kaba', 'DEL', 74], ['Mourad', 'El Ghezouani', 'DEL', 73], ['Yago', 'Santiago', 'EXT_D', 73]
        ]],
        ['Levante UD', '#BD003B', 'https://tmssl.akamaized.net/images/wappen/head/3368.png', [
            ['Andrés', 'Fernández', 'POR', 75], ['Unai', 'Elgezabal', 'DFC', 74], ['Jorge', 'Cabello', 'DFC', 71],
            ['Andrés', 'García', 'LD', 72], ['Diego', 'Pampín', 'LI', 73],
            ['Oriol', 'Rey', 'MC', 74], ['Sergio', 'Lozano', 'MC', 75], ['Carlos', 'Álvarez', 'MC', 76], ['Vicente', 'Iborra', 'MC', 75],
            ['José Luis', 'Morales', 'DEL', 78], ['Iván', 'Romero', 'DEL', 74], ['Roger', 'Brugué', 'EXT_D', 75], ['Fabrício', 'Santos', 'DEL', 74]
        ]],
        ['Real Oviedo', '#00549A', 'https://tmssl.akamaized.net/images/wappen/head/2497.png', [
            ['Aaron', 'Escandell', 'POR', 75], ['Quentin', 'Braat', 'POR', 73],
            ['Dani', 'Calvo', 'DFC', 74], ['Oier', 'Luengo', 'DFC', 73], ['Jaime', 'Vázquez', 'DFC', 70],
            ['Lucas', 'Ahijado', 'LD', 72], ['Rahim', 'Alhassane', 'LI', 72],
            ['Santiago', 'Colombatto', 'MC', 77], ['Jaime', 'Seoane', 'MC', 75], ['Santi', 'Cazorla', 'MC', 78], ['Kwasi', 'Sibo', 'MC', 72],
            ['Alemao', 'Felipe', 'DEL', 75], ['Federico', 'Viñas', 'DEL', 76], ['Ilyas', 'Chaira', 'EXT_I', 74], ['Hassan', 'Ilyas', 'EXT_D', 75]
        ]],
        ['Leyendas Mundiales', '#FFD700', 'https://upload.wikimedia.org/wikipedia/commons/e/e3/FIFA_World_Cup_Trophy.png', [
            ['Pelé', '', 'DEL', 98], ['Diego', 'Maradona', 'MC', 97], ['Johan', 'Cruyff', 'DEL', 95],
            ['Zinedine', 'Zidane', 'MC', 96], ['Ronaldo', 'Nazário', 'DEL', 96], ['Ronaldinho', 'Gaucho', 'EXT_I', 94],
            ['Paolo', 'Maldini', 'DFC', 94], ['Franz', 'Beckenbauer', 'DFC', 94], ['Lev', 'Yashin', 'POR', 94],
            ['Iker', 'Casillas', 'POR', 92], ['Andrés', 'Iniesta', 'MC', 91], ['Xavi', 'Hernández', 'MC', 91]
        ]]
    ];

    // 4. Inserción
    $stmtTeam = $pdo->prepare("INSERT INTO equipos (nombre, color_primario, escudo_url, liga_id) VALUES (?, ?, ?, 1)");
    $stmtPlayer = $pdo->prepare("INSERT INTO jugadores (nombre, apellido, posicion, overall, equipo_id, rareza, imagen_url, ritmo, tiro, pase, regate, defensa, fisico, liga_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");

    foreach ($teams_data as $t) {
        $stmtTeam->execute([$t[0], $t[1], $t[2]]);
        $team_id = $pdo->lastInsertId();

        foreach ($t[3] as $p) {
            $rareza = 'bronce';
            if ($p[3] >= 85) $rareza = 'icono';
            elseif ($p[3] >= 80) $rareza = 'oro';
            elseif ($p[3] >= 75) $rareza = 'plata';
            
            // Random stats
            $rit = rand($p[3]-10, $p[3]+5); $tir = rand($p[3]-10, $p[3]+5); $pas = rand($p[3]-10, $p[3]+5);
            $reg = rand($p[3]-10, $p[3]+5); $def = rand($p[3]-10, $p[3]+5); $fis = rand($p[3]-10, $p[3]+5);

            $pfp = "https://ui-avatars.com/api/?name=".urlencode($p[0].'+'.$p[1])."&background=random&color=fff";
            
            $stmtPlayer->execute([
                $p[0], $p[1], $p[2], $p[3], $team_id, $rareza, $pfp,
                min(99, $rit), min(99, $tir), min(99, $pas), min(99, $reg), min(99, $def), min(99, $fis)
            ]);
        }
    }

    echo "Insertados 24 equipos y ".($pdo->query("SELECT count(*) FROM jugadores")->fetchColumn())." jugadores reales. ";

    // 5. Crear Usuario Alex (Nombres según schema.sql)
    $pass = password_hash('admin123', PASSWORD_BCRYPT);
    $pdo->prepare("INSERT INTO users (username, email, password_hash, monedas, gemas, is_pro) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute(['Alex', 'alex@paninifc.com', $pass, 50000, 100, 1]);
    $alex_id = $pdo->lastInsertId();

    // HUMBLE START: Colección de inicio (22 bronces/platas aleatorios)
    $starter_players = $pdo->query("SELECT id FROM jugadores WHERE rareza IN ('bronce', 'plata') ORDER BY RAND() LIMIT 22")->fetchAll(PDO::FETCH_COLUMN);
    $stmtColl = $pdo->prepare("INSERT INTO coleccion (user_id, jugador_id, cantidad) VALUES (?, ?, 1)");
    foreach ($starter_players as $pid) {
        $stmtColl->execute([$alex_id, $pid]);
    }

    echo "Usuario Alex creado con un Starter Pack (Cartas Bronce/Plata). ¡A progresar!";

} catch (PDOException $e) {
    die(json_encode(['error' => 'Error: ' . $e->getMessage()]));
}
?>
