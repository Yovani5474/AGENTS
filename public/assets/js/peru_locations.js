const peruLocations = {
    "Amazonas": {
        "Chachapoyas": ["Chachapoyas", "Huancas", "Leimebamba", "Molinopampa", "Ocobamba"],
        "Bagua": ["Bagua", "Aramango", "Copallín", "Imaza", "La Peca"],
        "Bongará": ["Jumbilla", "Cuispes", "Churuja", "Corralpampa", "Huambo"],
        "Condorcanqui": ["Nieva", "El Cenepa", "Río Santiago", "San Andrés"],
        "Luya": ["Luya", "Lamud", "Camporredondo", "Colmé", "Inguilpata"],
        "Rodríguez de Mendoza": ["San Antonio", "Catarroja", "Huicungo", "Limabamba", "Mariscal Benavides"],
        "Utcubamba": ["Bagua Grande", "Cumba", "El Milagro", "Jazán", "Monteagudo"]
    },
    "Ancash": {
        "Huaraz": ["Huaraz", "Casa Blanca", "Independencia", "Jirón", "Olleros"],
        "Aija": ["Aija", "Carhuaz", "Huayán", "La Merced", "Santiago de Chile"],
        "Antonio Raymondi": ["Llamellín", "Acobamba", "Acochaca", "Chaccho", "Chingas"],
        "Asunción": ["Chacas", "Acochaca", "Champas", "Huallanca", "San Juan"],
        "Bolognesi": ["Chiquián", "Cajatambo", "Pacllón", "San Miguel", "Canis"],
        "Carhuaz": ["Carhuaz", "Acopampa", "Amashca", "Anta", "Ataquero"],
        "Casma": ["Casma", "Buena Vista", "Huacapampa", "Matarani", "Yaután"],
        "Corongo": ["Corongo", "Aco", "Bambas", "Cuya", "Huayllacayan"],
        "Huari": ["Huari", "Anra", "Cajay", "Chavín de Huántar", "Huacachi"],
        "Huarmey": ["Huarmey", "Culebras", "Huayán", "Malvas", "Pariacoto"],
        "Huaylas": ["Caraz", "Huallanca", "Huata", "Huaylas", "Mato"],
        "Mariscal Luzuriaga": ["Piscobamba", "Casgash", "Lucma", "Musga", "Yauya"],
        "Ocros": ["Ocros", "Acopalca", "Cachicadán", "Conchucos", "Llipa"],
        "Pallasca": ["Cabana", "Bolognesi", "Conchucos", "Huandoval", "Llumpa"],
        "Pomabamba": ["Pomabamba", "Huacaschuque", "Parobamba", "Quinuabamba", "San Luis"],
        "Recuay": ["Recuay", "Catac", "Cotaparaco", "Huayllacayan", "Ticapampa"],
        "Santa": ["Chimbote", "Cáceres del Perú", "Coishco", "Huallanca", "Nepeña"],
        "Sihuas": ["Sihuas", "Acobamba", "Alfonso Ugarte", "Cashapampa", "Chingalpo"],
        "Yungay": ["Yungay", "Cascapara", "Mancos", "Quillo", "Ranrahirca"]
    },
    "Apurímac": {
        "Abancay": ["Abancay", "Cachora", "Chacoche", "Curahuasi", "Huancaray"],
        "Andahuaylas": ["Andahuaylas", "Andarapa", "Chiara", "Huancaray", "San Pedro"],
        "Antabamba": ["Antabamba", "Cabanaconde", "Cayarani", "Huacochur", "Oropesa"],
        "Aymaraes": ["Chalhuanca", "Caraybamba", "Colcabamba", "Huayllati", "Huancarama"],
        "Cotabambas": ["Tambobamba", "Cotabambas", "Coyllurqui", "Haquira", "Mara"],
        "Chincheros": ["Chincheros", "Anco-Huallo", "Cocharcas", "Huaccana", "Ocobamba"],
        "Grau": ["Chuquibambilla", "Curpahuasi", "Huayllati", "Pataypampa", "San Antonio"]
    },
    "Arequipa": {
        "Arequipa": ["Arequipa", "Cayma", "Cerro Colorado", "Characato", "Chiguata"],
        "Camaná": ["Camaná", "José María Quimper", "Mariscal Cáceres", "Mollebaya", "Nicolás de Piérola"],
        "Caravelí": ["Caravelí", "Acarí", "Atico", "Cahuacho", "Chala"],
        "Castilla": ["Aplao", "Añaquipa", "Chachas", "Choco", "Huancarqui"],
        "Caylloma": ["Chivay", "Achoma", "Cabanaconde", "Callalli", "Coporaque"],
        "Condesuyos": ["Chuquibamba", "Andaray", "Cayarani", "Chichas", "Iray"],
        "Islay": ["Mollendo", "Dean Valdivia", "Islay", "Mejía", "Valley"],
        "La Unión": ["Cotahuasi", "Alca", "Charcana", "Huaynacotas", "Pampamarca"]
    },
    "Ayacucho": {
        "Huamanga": ["Ayacucho", "Acocro", "Andrés Avelino Cáceres", "Carmen Alto", "Jesus Nazareno"],
        "Cangallo": ["Cangallo", "Chuschi", "Los Morochucos", "Paras", "Totos"],
        "Huanca Sancos": ["Huanca Sancos", "Carhuanca", "Santiago de Pischa", "Sancos"],
        "Huanta": ["Huanta", "Ayna", "Luricocha", "Santillana", "Uchuraccay"],
        "La Mar": ["San Miguel", "Anco", "Chilcas", "Chungui", "Luis Carranza"],
        "Lucanas": ["Puquio", "Aucara", "Cabana", "Carmen Salcedo", "Chipao"],
        "Parinacochas": ["Coracora", "Chacas", "Coronel Ortiz", "Pausa", "Pomacocha"],
        "Sucre": ["Querobamba", "Belen", "Chacco", "Morcolla", "Santiago de Pischa"],
        "Víctor Fajardo": ["Huancapi", "Apongo", "Asquipa", "Colca", "Huamanpampa"],
        "Vilcas Huamán": ["Vilcas Huamán", "Carhuanca", "Concepción", "Huambalpa", "Vischongo"]
    },
    "Cajamarca": {
        "Cajamarca": ["Cajamarca", "Asunción", "Baños del Inca", "Chetilla", "Encañada"],
        "Cajabamba": ["Cajabamba", "Cachachi", "Condebamba", "Sitacocha"],
        "Celendín": ["Celendín", "Chugur", "Jorge Chávez", "Miguel Iglesias", "Sucre"],
        "Chota": ["Chota", "Anguía", "Chiguirip", "Cochabamba", "Huambos"],
        "Contumazá": ["Contumazá", "Cupisnique", "Guzmán", "Paiján", "Talambo"],
        "Cutervo": ["Cutervo", "Callayuc", "Cujillo", "La Ramada", "Pimpingos"],
        "Hualgayoc": ["Bambamarca", "Chugur", "Hualgayoc", "San Miguel", "Sedalí"],
        "Jaén": ["Jaén", "Bellavista", "Chirinos", "Huabal", "Pomahuaca"],
        "San Ignacio": ["San Ignacio", "Chirinos", "Hualgayoc", "La Coipa", "San José"],
        "San Marcos": ["San Marcos", "Bambamarca", "Gregorio Pita", "Ichocán", "Pedro Gálvez"],
        "San Miguel": ["San Miguel", "Catilluc", "El Prado", "La Florida", "San Silvestre"],
        "San Pablo": ["San Pablo", "Nanchoc", "San Bernardino", "San Luis", "Tumbaden"],
        "Santa Cruz": ["Santa Cruz", "Andabamba", "Catache", "La Esperanza", "Pallanca"]
    },
    "Callao": {
        "Callao": ["Callao", "Bellavista", "Carmen de la Legua", "Downtown", "La Perla", "Mi Perú", "Ventanilla"]
    },
    "Cusco": {
        "Cusco": ["Cusco", "San Jerónimo", "San Sebastián", "Santiago", "Wanchaq"],
        "Acomayo": ["Sicuani", "Acomayo", "Acopia", "Checacupe", "Mosoc Llacta"],
        "Anta": ["Anta", "Ancahuasi", "Cachimayo", "Chinchero", "Huarocondo"],
        "Calca": ["Calca", "Coyllurqui", "Lamay", "Pisac", "Taray"],
        "Canas": ["Yanaoca", "Checacupe", "Langui", "Pichigua", "Tupac Amaru"],
        "Canchis": ["Sicuani", "Checacupe", "Combapata", "Marangani", "Pitumarca"],
        "Chumbivilcas": ["Velille", "Capacmarca", "Chamaca", "Colquemarca", "Livitaca"],
        "Espinar": ["Yauri", "Coporaque", "Condoroma", "Espinar", "Pichigua"],
        "La Convención": ["Quillabamba", "Echarate", "Huayopata", "Maranura", "Ocobamba"],
        "Paruro": ["Paruro", "Ccapi", "Chaquircillo", "Colcha", "Paccaritambo"],
        "Paucartambo": ["Paucartambo", "Caicay", "Challabamba", "Colquepata", "Huancarani"],
        "Quispicanchi": ["Urcos", "Andahuaylillas", "Ccarhuayo", "Cusipata", "Lucre"]
    },
    "Huancavelica": {
        "Huancavelica": ["Huancavelica", "Acobambilla", "Acoria", "Ccochaccasa", "Huachocolpa"],
        "Acobamba": ["Acobamba", "Andaymarca", "Anta", "Caja Mariscal Cáceres", "Manta"],
        "Angaraes": ["Lircay", "Ccochaccasa", "Huayllapampa", "Julcamarca", "San Pedro"],
        "Castrovirreyna": ["Castrovirreyna", "Capillas", "Chupamarca", "Cocas", "Huamatambo"],
        "Churcampa": ["Churcampa", "Anco", "Chinchilla", "La Merced", "Locroja"],
        "Huaytará": ["Huaytará", "Ayaví", "Cordovilla", "Huayllay Grande", "Quicacha"],
        "Tayacaja": ["Pampas", "Acostambo", "Ahualyca", "Colcabamba", "Daniel Hernández"]
    },
    "Huánuco": {
        "Huánuco": ["Huánuco", "Amarilis", "Chinchao", "Churubamba", "Margos"],
        "Ambo": ["Ambo", "Cayhuayna", "Colpas", "Conchamarca", "San Francisco"],
        "Dos de Mayo": ["La Unión", "Chaglla", "Marias", "Pachas", "Quivilla"],
        "Huacaybamba": ["Huacaybamba", "Cochabamba", "Pinra", "Tomayquichua"],
        "Huamalíes": ["Llata", "Arahuay", "Chavín de Pariarca", "Jacas Grande", "Monzón"],
        "Leoncio Prado": ["Tingo María", "Luyando", "Marañón", "Pucayacu", "Rupa Rupa"],
        "Marañón": ["Huacrachuco", "Cholón", "San Buenaventura", "San Pedro", "Yanabamba"],
        "Pachitea": ["Panao", "Asunción", "Molino", "Pueblo Nuevo", "Uchiza"],
        "Puerto Inca": ["Puerto Inca", "Codo del Pozuzo", "Honoria", "Llallapata", "Yuyapichis"],
        "Yarowilca": ["Chaglla", "Aucayacu", "Chinchao", "Obas", "Pillco Marca"]
    },
    "Ica": {
        "Ica": ["Ica", "La Tinguiña", "Los Aquijes", "Ocucaje", "Pachacutec", "Parcona", "Pueblo Nuevo", "Salas", "San José de los Molinos", "San Juan Bautista", "Santiago", "Subtanjalla", "Tate", "Yauca del Rosario"],
        "Chincha": ["Chincha Alta", "Chincha Baja", "Alto Larán", "El Carmen", "Grocio Prado", "Pueblo Nuevo", "Sunampe"],
        "Nazca": ["Nazca", "El Ingenio", "Marcona", "Vista Alegre"],
        "Palpa": ["Palpa", "Llipata", "Río Grande", "Santa Cruz", "Tibillo"],
        "Pisco": ["Pisco", "Huancané", "Independencia", "Paracas", "San Andrés", "San Clemente", "Tupac Amaru Inca"]
    },
    "Junín": {
        "Huancayo": ["Huancayo", "Chacapampa", "Chilca", "Chongos Alto", "Chongos Bajo", "El Tambo", "Huacrapuquio", "Huancán", "Hualhuas", "Huasicancha", "Huayucachi", "Izcuchaca", "Pilcomayo", "Sapallanga", "San Agustín", "San Jerónimo", "Santo Domingo de Acobamba", "Viques"],
        "Concepción": ["Concepción", "Aco", "Andamarca", "Comas", "Heroinas Toledo", "Manzanay", "Mariscal Castilla", "Matahuasi", "Nuestras de Julio", "Orcotuna", "San José de Quero", "Santa Rosa", "Vicsco"],
        "Chanchamayo": ["La Merced", "Chanchamayo", "El Molino", "Pichanaki", "San Luis de Shuaro", "San Ramón", "Villa Rica"],
        "Jauja": ["Jauja", "Acolla", "Apata", "Ataura", "Canchayllo", "Curicaca", "El Mantaro", "Huamalí", "Huancán", "Huaripampa", "Lauclín", "Llacsapalca", "Marco", "Matahuasi", "Molinos", "Muquyaque", "Pomacancha", "Ricrán", "San Lorenzo", "San Pedro de Chaulán", "Sausa", "Sincos", "Tunanmarca", "Yauli"],
        "Junín": ["Junín", "Carhuamayo", "Huasahuasi", "Ondores", "San Pedro de Junín", "Tarma"],
        "Satipo": ["Satipo", "Coviriali", "Llaylla", "Mazamari", "Pampa Hermosa", "Pangoa", "Río Negro", "San Martín de Pangoa"],
        "Tarma": ["Tarma", "Acobamba", "Huaricolca", "Huasahuasi", "La Unión", "Palcamayo", "Palca", "San Pedro de Saño", "Tapo"],
        "Yauli": ["La Oroya", "Casma", "Chaquicocha", "Huayhuay", "Huariaca", "Marcapomacocha", "Morococha", "Paccha", "Santa Rosa de Sacco", "Suitucancha", "Ticlio", "Yauli"]
    },
    "La Libertad": {
        "Trujillo": ["Trujillo", "El Porvenir", "Flores de Cañaán", "Huanchaco", "La Esperanza", "Laredo", "Moche", "Porvenir", "Salaverry", "Simbal", "Victor Larco"],
        "Ascope": ["Ascope", "Chocope", "Chimú", "Casa Grande", "Paiján", "Rázuri", "Santiago de Cao"],
        "Bolívar": ["Bolívar", "Bambamarca", "Condormarca", "Longotea", "Uchumarca"],
        "Chepén": ["Chepén", "Pacanga", "Pueblo Nuevo"],
        "Gran Chimú": ["Cascas", "Sayapullo"],
        "Julcán": ["Julcán", "Calenguito", "Carabamba", "Huaso"],
        "Otuzco": ["Otuzco", "Agallpampa", "Charat", "Hualgayoc", "La Cuesta", "Mache", "Paranday", "Sinsicap"],
        "Pacasmayo": ["San Pedro de Llocanega", "Guadalupito", "Jequetepeque", "Pacasmayo", "Paiján", "San José"],
        "Pataz": ["Pataz", "Chillia", "Huagllún", "Huaylillas", "Pias", "San Luis", "Tayabamba"],
        "Santiago de Chuco": ["Santiago de Chuco", "Angasmarca", "Cachicadán", "Mollepata", "Quiruvilca", "Santa Clara"],
        "Sánchez Carrión": ["Huamachuco", "Cachicadán", "Chugay", "Mollebamba", "Santiago de Chuco", "Sanagorán"],
        "Virú": ["Virú", "Chao", "Guadalupito"]
    },
    "Lambayeque": {
        "Chiclayo": ["Chiclayo", "Chongoyape", "José Leonardo Ortiz", "La Victoria", "Lambayeque", "Oyotún", "Pimentel", "Pucalá", "Reque", "Santa Rosa", "Tumán"],
        "Ferreñafe": ["Ferreñafe", "Cañaris", "Incahuasi", "Manuel Sección Segunda", "Pítipo", "Pueblo Nuevo", "San José"],
        "Lambayeque": ["Lambayeque", "Illimo", "Jayanca", "Mochumí", "Motupe", "Olmos", "Salas", "Túcume"]
    },
    "Lima": {
        "Lima": ["Lima", "Ancón", "Ate", "Barranco", "Breña", "Carabayllo", "Chaclacayo", "Chorrillos", "Cieneguilla", "Comas", "El Agustino", "Independencia", "Jesús María", "La Molina", "La Victoria", "Lince", "Los Olivos", "Lurigancho", "Magdalena del Mar", "Miraflores", "Pueblo Libre", "Puente Piedra", "Rímac", "San Borja", "San Isidro", "San Juan de Lurigancho", "San Juan de Miraflores", "San Luis", "San Martín de Porres", "San Miguel", "Santa Anita", "Santa María del Mar", "Santiago de Surco", "Surquillo", "Villa El Salvador", "Villa María del Triunfo"],
        "Barranca": ["Barranca", "Paramonga", "Pativilca", "Supe", "Supe Puerto"],
        "Cajatambo": ["Cajatambo", "Copa", "Gorgor", "Huancapón", "Manas", "San Pedro"],
        "Canta": ["Canta", "Arahuay", "Atavillos Alto", "Atavillos Bajo", "Cochamarca", "Huamantanga", "Obrajillo", "San Buenaventura", "Santa Rosa de Quives"],
        "Cañete": ["San Vicente de Cañete", "Asia", "Calango", "Cerro Azul", "Chilca", "Coayllo", "Imperial", "Lunahuaná", "Mala", "Omas", "Pacarán", "Quilmaná", "San Luis", "Santa Cruz de Flores", "Zúñiga"],
        "Huaral": ["Huaral", "Atavillos Alto", "Atavillos Bajo", "Aucallama", "Chancay", "Chancayllo", "Huando", "Ihuarí", "Lampián", "Paccho", "Sumbilca"],
        "Huarochirí": ["Matucana", "Antioquía", "Carampoma", "Chicla", "Cuenca", "Huacach", "Huancaya", "Huarochirí", "Laraos", "Matahuasi", "Nicolas de Rivera", "San Andrés de Tupicocha", "San Damián", "San Juan de Iris", "San Lorenzo de Quinti", "San Mateo", "San Mateo de Otao", "San Pedro de Huancayre", "Santa Cruz de Cocachacra", "Santiago de Tuna", "Santiago de Anchucaya", "Santo Domingo de los Olleros", "Surco"],
        "Huaura": ["Huacho", "Caleta de Carquín", "Chepen", "Huaura", "Leoncio Prado", "Paccho", "Santa Leonor", "Santa María", "Sayan", "Végueta"],
        "Oyón": ["Oyón", "Cochas", "Lauyán", "Naván", "Pachas", "Ragán", "San Juan de Cañete", "Yamón"],
        "Yauyos": ["Yauyos", "Alis", "Allauca", "Ayaviri", "Azángaro", "Caranca", "Catahuasi", "Cochas", "Colca", "Huancaya", "Huancani", "Huantán", "Huangascar", "Huayllán", "Laraos", "Mala", "Miraflores", "Omas", "Pacarán", "Quilmaná", "San Andrés de Tupicocha", "San Pedro de Huancayre", "San Pedro de Pilas", "Tanta", "Tomas", "Tupicocha", "Vitis", "Yauyos"]
    },
    "Loreto": {
        "Maynas": ["Iquitos", "Alto Nanay", "Bajo Nanay", "Fernando Lores", "Indiana", "Mazán", "Naplo", "Padre Abad", "Punchana", "Torres Causana"],
        "Alto Amazonas": ["Yurimaguas", "Balsapuerto", "Cahuapanas", "Lagunas", "Manseriche", "Morona", "Pastaza", "Santa Cruz", "Uruguay"],
        "Datem del Marañón": ["San Lorenzo", "Balsapuerto", "Cahuapanas", "Lagunas", "Manseriche", "Morona", "Pastaza", "Santa Cruz", "Uruguay"],
        "Loreto": ["Nauta", "Alto Tapiche", "Indiana", "Mariscal Ramón Castilla", "Requena", "Tapiche", "Tigre", "Urarinas", "Yavari"],
        "Mariscal Ramón Castilla": ["Caballococha", "Ramón Castilla", "San Pablo", "Yavari"],
        "Requena": ["Requena", "Alto Tapiche", "Caballococha", "Maquía", "Puerto Alegre", "Puerto Hamburgo", "Puerto Indiana", "Puerto Lagunas", "Puerto Rico", "Puerto Soplin", "Puerto Ucayali", "Puerto Yurimaguas", "Puerto Zungaro", "Soplin", "Vargas Guerra", "Yavari"],
        "Ucayali": ["Contamana", "Alto Tapiche", "Buenavista", "Cahuapanas", "Contamana", "Inuya", "Maparajo", "Pucallpa", "Puerto Bermúdez", "Puerto Ocopa", "Puerto Soplin", "Puerto Yurimaguas", "San Antonio", "San Miguel", "Shiringayoc", "Tahuana", "Tigre", "Ucayali", "Yavari"],
        "Putumayo": ["San Antonio del Estrella", "Colonia", "Florida", "Putumayo", "Rosa", "San Antonio", "San Miguel", "Teniente"],
        "Amazonas": ["San Pablo", "Chachapoyas", "Huancas", "Leimebamba", "Molinopampa", "Ocobamba"]
    },
    "Madre de Dios": {
        "Tambopata": ["Puerto Maldonado", "Bellavista", "Inambari", "Laberinto", "Las Piedras", "Madre de Dios", "Pampamapa", "Puerto Arturo", "Puerto Maldonado", "San José", "Tambopata"],
        "Manu": ["Manu", "Boca Colorado", "Boca Manu", "Fitzcarrald", "Madre de Dios", "Manu", "Piedras", "Salvación", "Shintuya", "Tambopata"],
        "Tahuamanu": ["Iñapari", "Iberia", "Iñapari", "Tahuamanu"]
    },
    "Moquegua": {
        "Mariscal Nieto": ["Moquegua", "Carumas", "Cuchumbaya", "Ichuña", "La Capilla", "Lloque", "Matalaque", "Moquegua", "Puente de Inca", "Quinistaquillas", "San Cristóbal", "Torata", "Ubique", "Yunga"],
        "General Sánchez Cerro": ["Ilo", "Cocachacra", "Ilo", "Punta de Bombón", "Punta Coles"],
        "Ilo": ["Ilo", "Cocachacra", "Punta de Bombón", "Punta Coles"]
    },
    "Pasco": {
        "Pasco": ["Cerro de Pasco", "Chaupimarca", "Huachón", "Huariaca", "Huayllay", "Ninacaca", "Pallanchacra", "Paucartambo", "San Francisco de Asís", "Simón Bolívar", "Ticlio", "Tinyahuarco", "Yanacancha", "Yauli"],
        "Daniel Alcides Carrión": ["Yanahuanca", "Carhuamayo", "Chaupimarca", "Conchamarca", "Goyllar", "Marcapomacocha", "Paccha", "San Pedro de Pillao", "Tapuc", "Ticlio", "Yanahuanca"],
        "Oxapampa": ["Oxapampa", "Chontabamba", "Huancabamba", "Palcazu", "Pozuzo", "Puerto Bermúdez", "San Luis de Shuaro", "San Martín de Pangoa", "Villa Rica"],
        "Oxapampa": ["Huariaca", "Acobamba", "Agocha", "Andaymarca", "Anta", "Caja", "Mariscal Cáceres", "Manta", "San Pedro de Huancaray"]
    },
    "Piura": {
        "Piura": ["Piura", "Castilla", "Catacaos", "Cura Mori", "El Tallán", "La Arena", "La Unión", "Las Lomas", "Parcona", "Tambogrande", "Veintiséis de Octubre"],
        "Ayabaca": ["Ayabaca", "Frias", "Huancabamba", "Pacaipampa", "Sicchez", "Sullana"],
        "Huancabamba": ["Huancabamba", "Huarmaca", "Sicchez", "Sondor"],
        "Morropón": ["Morropón", "Buenos Aires", "Chulucanas", "La Matanza", "Morropón", "Salitral", "San Juan de Bigote", "Santo Domingo", "Santa Catalina de Mossa"],
        "Paita": ["Paita", "Amotape", "Colán", "La Huaca", "Paita", "Talara", "Vichayal"],
        "Sullana": ["Sullana", "Bellavista", "Ignacio Escudero", "Lanceros", "Miguel Checa", "Querecotillo", "Sullana"],
        "Talara": ["Talara", "Lobitos", "Negritos", "Organos", "Talara"],
        "Sechura": ["Sechura", "Bellavista", "Cristo Nos Valga", "Río Grande", "Sechura"]
    },
    "Puno": {
        "Puno": ["Puno", "Acora", "Amantani", "Anapia", "Antauta", "Atuncolla", "Capachica", "Chucuito", "Coata", "Copani", "Huancané", "Huata", "Huillopampa", "Juli", "Juliaca", "Kelluyo", "Llave", "Mañazo", "Mojollo", "Puno", "Pusi", "San Antonio", "San José", "San Luis", "Samán", "Taraco", "Tinque", "Umasuyu", "Vilque Chico", "Vilque Grande", "Yunguyo"],
        "Azángaro": ["Azángaro", "Achaya", "Arapa", "Asillo", "Camilaca", "Chupa", "Cupi", "José Domingo Choquehuanca", "Muñani", "Potoni", "San Antón", "San José", "San Juan de Salinas", "San Pedro", "Saman", "Santiago de Pupuja", "Tirapata", "Yanacocha"],
        "Carabaya": ["Macusani", "Ajoyani", "Aliasa", "Callao", "Caylloma", "Corani", "Crucero", "Ituata", "Ollachea", "San Gabán", "San Antonio", "Usicayos"],
        "Chucuito": ["Juli", "Desaguadero", "Juli", "Kelluyo", "Pisacoma", "Pomata", "Unicachi", "Zepita"],
        "El Collao": ["Ilave", "Capaso", "Conduriri", "Huacullani", "Ilave", "Pilcuyo", "Santa Rosa", "Sullapata"],
        "Huancané": ["Huancané", "Coata", "Huancané", "Huasaccallu", "Moho", "Pusi", "Ramón", "Taraco", "Untavi", "Vilque Chico"],
        "Lampa": ["Lampa", "Cabanillas", "Cerro Colorado", "Lampa", "Laripampa", "Pucará", "Santa Lucía", "Santiago", "Tiquina", "Vilavila"],
        "Melgar": ["Ayaviri", "Ayaviri", "Cuchillo", "Santa Rosa", "Tirapata", "Umachiri"],
        "Moho": ["Moho", "Conima", "Huayrapata", "Moho", "Taraco", "Untavi"],
        "Puno": ["San Antonio", "San Antonio", "Choquehuanca", "José Domingo", "Huancané", "Pusi", "Taraco"],
        "San Román": ["Juliaca", "Cabana", "Cabranillas", "Calapuja", "Camilaca", "Caracoto", "Choquehuanca", "Huancané", "Huatasani", "Lampa", "Llave", "Mañazo", "Nicasio", "Pomata", "San Antonio", "San José", "San Luis", "Samán", "Taraco", "Tinque", "Umasuyu", "Vilque Chico", "Vilque Grande", "Yunguyo"],
        "Sandia": ["Sandia", "Cuyocuyo", "Limbani", "Patambuco", "Phara", "Quiaca", "San Juan del Oro", "Sandia", "Yanahuaya"],
        "Yunguyo": ["Yunguyo", "Anapia", "Cuti", "Ollaraya", "Ticani", "Unicachi", "Yunguyo"]
    },
    "San Martín": {
        "Moyobamba": ["Moyobamba", "Calzada", "Eloy Alfaro", "Huacar", "Moyobamba", "Pardo Miguel", "Soritor", "Yantalo"],
        "Bellavista": ["Bellavista", "Alto de la Alianza", "Bellavista", "Huallaga", "Juan Guerra", "Picota", "San Pablo", "San Rafael", "San Roque de Cumbaza", "Shatoja"],
        "El Dorado": ["San José de Sisa", "Agua Blanca", "El Dorado", "San José de Sisa", "San Martín", "Santa Rosa", "Shatoja"],
        "Huallaga": ["Saposoa", "Alto de la Alianza", "Bellavista", "Huallaga", "Juan Guerra", "Picota", "San Pablo", "San Rafael", "San Roque de Cumbaza", "Shatoja"],
        "Lamas": ["Lamas", "Alonso de Alvarado", "Barranca", "Caucapa", "Cuñumbuqui", "Lamas", "Pinto Recodo", "San Roque de Cumbaza", "Shatoja"],
        "Mariscal Cáceres": ["Juanjuí", "Bellavista", "Huacar", "Moyobamba", "Pardo Miguel", "Saposoa", "Yantalo"],
        "Moyobamba": ["Pardo Miguel", "Calzada", "Eloy Alfaro", "Huacar", "Moyobamba", "Pardo Miguel", "Soritor", "Yantalo"],
        "Picota": ["Picota", "Alto de la Alianza", "Bellavista", "Huallaga", "Juan Guerra", "Picota", "San Pablo", "San Rafael", "San Roque de Cumbaza", "Shatoja"],
        "Rioja": ["Rioja", "Awajún", "Cajpuna", "El Cautivo", "Pardo Miguel", "Posic", "Pucacuro", "Río Grande", "San Fernando", "San Martín", "Santa Rosa", "Yurimaguas"],
        "San Martín": ["Tarapoto", "Alberto Leveau", "Cacatachi", "Chazuta", "El Porvenir", "Huimbayoc", "Juan Guerra", "La Banda", "Moyobamba", "Pardo Miguel", "Pinto Recodo", "San Antonio", "San Martín", "Shapaja", "Soritor", "Tarapoto", "Yantalo"],
        "Tocache": ["Tocache", "Tocache", "Uchiza"]
    },
    "Tacna": {
        "Tacna": ["Tacna", "Calana", "Ciudad Nueva", "Cochabamba", "Coronel Gregorio Albarracín Lanchipa", "Inclán", "Pachía", "Pocollay", "Sama", "Tacna", "Torata"],
        "Candarave": ["Candarave", "Cairani", "Candarave", "Curibaya", "Quilahuani"],
        "Jorge Basadre": ["Locumba", "Ilabaya", "Ite", "Locumba", "Ocotúe"],
        "Tarata": ["Tarata", "Candarave", "Estique", "Estique Pampa", "Sitajara", "Susapaya", "Tarucachi", "Tarata"]
    },
    "Tumbes": {
        "Tumbes": ["Tumbes", "Corrales", "La Cruz", "Pampas de Hospital", "San Jacinto", "San Juan de la Virgen", "Tumbes"],
        "Contralmirante Villar": ["Zorritos", "Cerro Blanco", "Matapalo", "Punta Salinas", "Zorritos"],
        "Zarumilla": ["Zarumilla", "Aguas Verdes", "Matapalo", "Papayal", "Zarumilla"]
    },
    "Ucayali": {
        "Coronel Portillo": ["Pucallpa", "Callería", "Campoverde", "Cashiboya", "Irazola", "Manantay", "Masisea", "Nueva Requena", "Puerto Alegre", "Puerto Bermúdez", "Puerto Inca", "Puerto Ocopa", "Puerto Soplin", "Puerto Yurimaguas", "San Antonio", "San Martín", "San Miguel", "Tahuana", "Tigre", "Ucayali", "Yavari"],
        "Atalaya": ["Atalaya", "Boca Colorado", "Boca Manu", "Fitzcarrald", "Madre de Dios", "Manu", "Piedras", "Salvación", "Shintuya", "Tambopata"],
        "Padre Abad": ["Padre Abad", "Aguaytía", "Curimana", "Padre Abad", "Neshuya", "Yarinacocha"]
    }
};
