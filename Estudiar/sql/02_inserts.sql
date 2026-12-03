-- Archivo: sql/02_inserts.sql
-- Funci?n general: inserta los datos iniciales (semilla) en la base de datos.
-- Se importa SEGUNDO, despu?s de 01_tablas.sql y antes de 03_procedimientos.sql.
-- Contiene: proveedores, categor?as, subcategor?as, marcas, productos, artistas, clientes, sucursales, formas de pago, ventas de ejemplo, etc.
--
-- Forma general de un INSERT:
--   INSERT INTO tabla (columna1, columna2, ...) VALUES
--   (valor1, valor2, ...),   -- una fila
--   (valor1, valor2, ...);   -- ?ltima fila termina con ;
-- Los valores de texto van entre comillas simples '...'. NULL significa "sin valor".

SET NAMES utf8mb4; -- Codificaci?n UTF-8 para esta sesi?n
USE estudiar;      -- Selecciona la base de datos

-- =========================
-- PROVEEDORES: empresas que suministran productos
-- Columnas: (id_proveedor, nombre, id_calle, correo)
-- =========================
INSERT INTO proveedores (id_proveedor, nombre, id_calle, correo) VALUES
(1, 'Yamaha Argentina', NULL, 'ventas@proveedor1.com'),
(2, 'Fender LatAm', NULL, 'ventas@proveedor2.com'),
(3, 'Ibanez Import', NULL, 'ventas@proveedor3.com'),
(4, 'Gibson Dist', NULL, 'ventas@proveedor4.com'),
(5, 'Roland Sudamerica', NULL, 'ventas@proveedor5.com'),
(6, 'Korg General Music', NULL, 'ventas@proveedor6.com'),
(7, 'Distribuidora Musical SA', NULL, 'ventas@proveedor7.com');

-- =========================
-- CATEGOR?AS: grupos principales de productos
-- Columnas: (id_categoria, nombre, cant_subcategorias)
-- id_categoria se define manualmente (no es AUTO_INCREMENT en esta tabla)
-- =========================
INSERT INTO categoria (id_categoria, nombre, cant_subcategorias) VALUES
(1, 'Guitarras', 4),
(2, 'Pianos', 4),
(3, 'Reproductores', 3),
(4, 'Bajos', 3),
(5, 'Baterias', 5),
(6, 'Otros Instrumentos', 9),
(7, 'Audio', 4),
(8, 'Accesorios', 3);

-- =========================
-- SUBCATEGOR?AS: divisiones dentro de cada categor?a
-- Columnas: (nombre, id_subcategoria se genera solo, id_categoria)
-- El segundo valor de cada fila es el id_categoria al que pertenece
-- =========================
INSERT INTO subcategoria (nombre, id_categoria) VALUES
('Criollas', 1),
('Acusticas', 1),
('Electroacusticas', 1),
('Electricas', 1),
('Teclados', 2),
('Pianos Digitales', 2),
('Sintetizadores', 2),
('Pianos de Cola', 2),
('Vinilos', 3),
('CDs', 3),
('Cassettes', 3),
('Electricos', 4),
('Acusticos', 4),
('Pedales', 4),
('Acusticas', 5),
('Electroacusticas', 5),
('Banquetas', 5),
('Platillos', 5),
('Percucion', 5),
('Acordeones', 6),
('Clarinetes', 6),
('Flautas Traversas', 6),
('Flautas Dulces', 6),
('Saxos', 6),
('Trombones', 6),
('Trompetas', 6),
('Ukeleles', 6),
('Violines', 6),
('Auriculares', 7),
('Parlantes', 7),
('Microfonos', 7),
('Placas de Audio', 7),
('Fundas', 8),
('Cuerdas', 8),
('Estuches', 8);

-- =========================
-- MARCAS: fabricantes/marcas de productos
-- Columnas: (id_marca, nombre)
-- =========================
INSERT INTO marcas (id_marca, nombre) VALUES
(1, 'Yamaha'),
(2, 'Fender'),
(3, 'Ibanez'),
(4, 'Gibson'),
(5, 'Roland'),
(6, 'Korg'),
(7, 'Casio'),
(8, 'Kawai'),
(9, 'Steinway & Sons'),
(10, 'Music Man'),
(11, 'Warwick'),
(12, 'EBS'),
(13, 'BOSS'),
(14, 'MXR'),
(15, 'Pearl'),
(16, 'TAMA'),
(17, 'DW Drums'),
(18, 'Zildjian'),
(19, 'Sabian'),
(20, 'LP Percussion'),
(21, 'Hohner'),
(22, 'Buffet Crampon'),
(23, 'Selmer'),
(24, 'Bach'),
(25, 'Kala'),
(26, 'Stentor'),
(27, 'Sennheiser'),
(28, 'Audio-Technica'),
(29, 'Shure'),
(30, 'JBL'),
(31, 'KRK Systems'),
(32, 'Focusrite'),
(33, 'Universal Audio'),
(34, 'Gator'),
(35, 'D Addario'),
(36, 'Ernie Ball'),
(37, 'Alesis'),
(38, 'Takamine'),
(39, 'Martin'),
(40, 'Jupiter'),
(41, 'AKG');

-- =========================
-- PRODUCTOS: cat?logo principal de la tienda
-- Columnas: (modelo, codigo, descripcion, precio_venta, stock, id_subcategoria, id_marca, id_artista, id_proveedor, imagen_directorio)
-- imagen_directorio apunta a archivos/<id>.<ext>
-- id_artista NULL significa que no tiene artista asociado
-- =========================
INSERT INTO productos (modelo, codigo, descripcion, precio_venta, stock, id_subcategoria, id_marca, id_artista, id_proveedor, imagen_directorio) VALUES
('C40II Classical Guitar', 'YAM-C40II', 'Guitarra clasica de escala completa con tapa de abeto laminado, aros y fondo de meranti, diapason de palo de rosa y clavijeros cromados. Ideal para estudiantes por su comodidad y afinacion estable.', 159.99, 10, 1, 1, NULL, 1, 'archivos/1.jpg'),
('FC-1 Classical Natural', 'FEN-FC1-NAT', 'Guitarra clasica tradicional de cuerdas de nylon con tapa de abeto abombada, bracing en abanico y mastil de caoba suave al tacto. Tono calido y equilibrado.', 189.00, 10, 1, 2, NULL, 3, 'archivos/2.jpg'),
('GA3ECE Classical Cutaway', 'IBN-GA3ECE', 'Guitarra criolla clasica electroacustica con corte cutaway, cuerpo de pino abeto y caoba, microfono piezoelectrico Under Saddle y preamplificador con afinador.', 249.50, 10, 1, 3, NULL, 5, 'archivos/3.png'),
('D-28 Dreadnought Standard', 'MRT-D28-STD', 'La guitarra acustica dreadnought por excelencia. Tapa armonica de abeto Sitka macizo, aros y fondo de palisandro del este de India, con patron de varetaje para graves profundos.', 3199.00, 10, 2, 39, NULL, 2, 'archivos/4.webp'),
('GD11M-NS Mahogany Dreadnought', 'TAK-GD11M-NS', 'Guitarra acustica construida integramente en madera de caoba seleccionada con acabado natural satinado. Destaca por sus frecuencias medias calidas y buena proyeccion.', 279.00, 10, 2, 38, NULL, 4, 'archivos/5.jpg'),
('FG800 Solid Top Acoustic', 'YAM-FG800-NT', 'Guitarra acustica dreadnought de entrada con tapa maciza de abeto de Sitka, varetaje escalopado para mayor resonancia de graves y acabado natural brillante.', 229.99, 10, 2, 1, NULL, 6, 'archivos/6.jpg'),
('Newporter Player Sunburst', 'FEN-NW-PLY-SB', 'Guitarra electroacustica de formato mediano Newporter con tapa de abeto macizo, pala Stratocaster de 6 clavijas en linea y preamplificacion Fishman.', 449.99, 10, 3, 2, NULL, 1, 'archivos/7.webp'),
('AEG50 Black High Gloss', 'IBN-AEG50-BK', 'Cuerpo delgado electroacustico con tapa de abeto, aros y fondo de sapele, puente de palisandro y preamplificador Ibanez AEQ-TTS con pantalla LCD.', 329.99, 10, 3, 3, NULL, 7, 'archivos/8.webp'),
('APX600 Thin Body Natural', 'YAM-APX600-NT', 'Cuerpo delgado con cutaway ergonomico, boca ovalada caracteristica APX, pastilla piezoelectrica System65 y ecualizador de 3 bandas activo.', 349.00, 10, 3, 1, NULL, 3, 'archivos/9.webp'),
('Player II Stratocaster HSS Birch Green', 'FEN-PL2-STRAT-BG', 'Guitarra electrica de 6 cuerdas equipada con pastilla humbucker Player Series en puente y dos single-coils. Cuerpo de aliso, diapason de palisandro de radio 9.5 pulg y tremolo de 2 puntos.', 849.99, 10, 4, 2, NULL, 2, 'archivos/10.webp'),
('Les Paul Standard 60s Bourbon Burst', 'GIB-LPS60-BBB', 'Guitarra electrica clasica con cuerpo de caoba maciza, tapa de arce figurado AA, mastil de caoba con perfil fino de los 60 y pastillas Humbucker dobles.', 2799.00, 10, 4, 4, NULL, 4, 'archivos/11.jpg'),
('RG550 Genesis Collection White', 'IBN-RG550-WH', 'Fabricada en Japon. Modelo superstrat legendario con cuerpo de tilo, mastil Super Wizard de 5 piezas de arce/nogal, pastillas Ibanez V7/S1/V8 y puente tremolo Edge.', 999.99, 10, 4, 3, NULL, 1, 'archivos/12.jpg'),
('American Ultra Telecaster Butterscotch', 'FEN-ULTRA-TELE-BS', 'Guitarra de gama alta con contornos de cuerpo esculpidos, mastil en D moderno, pastillas Ultra Noiseless Vintage Tele y conmutador S-1 en la perilla de volumen.', 2199.99, 10, 4, 2, NULL, 6, 'archivos/13.webp'),
('SG Standard Heritage Cherry', 'GIB-SGS-HC', 'Iconico dise??o de doble cutaway de caoba ligera con golpeador negro de 5 capas, mastil de caoba de perfil redondeado y pastillas humbucker dobles.', 1799.00, 10, 4, 4, NULL, 5, 'archivos/14.webp'),
('Revstar Standard RSS20 Flash Green', 'YAM-RSS20-FGR', 'Guitarra inspirada en motocicletas Cafe Racer. Cuerpo de caoba ahuecado con refuerzos de carbono, pastillas humbucker Alnico V y selector Focus Switch pasivo.', 799.99, 10, 4, 1, NULL, 7, 'archivos/15.webp'),
('Casiotone CT-S300 Portable Keyboard', 'CAS-CTS300-BK', 'Teclado sensitivo de 61 teclas estilo piano con rueda de pitch bend, 400 tonos integrados, 77 ritmos de acompa??amiento y conexion USB MIDI. Dise??o portatil con asa.', 159.00, 10, 5, 7, NULL, 3, 'archivos/16.webp'),
('PSR-E373 61-Key Touch Sensitive', 'YAM-PSRE373', 'Teclado organizador dinamico equipado con el generador de tonos LSI de Yamaha, 622 voces de alta calidad, efectos DSP avanzados y lecciones integradas Y.E.S.', 219.99, 10, 5, 1, NULL, 1, 'archivos/17.jpg'),
('GO KEYS 61 Music Creation Keyboard', 'ROL-GOKEYS-61', 'Teclado creativo con funcion Loop Mix que permite componer canciones completas tocando notas individuales. Incluye conectividad Bluetooth Audio/MIDI y 500 sonidos.', 329.00, 10, 5, 5, NULL, 5, 'archivos/18.jpg'),
('P-225B Digital Piano Black', 'YAM-P225B', 'Piano digital compacto de 88 teclas contrapesadas con mecanismo Graded Hammer Compact (GHC), muestras del piano de cola Yamaha CFX y altavoces estereo.', 749.99, 10, 6, 1, NULL, 2, 'archivos/19.webp'),
('FP-30X Digital Piano Black', 'ROL-FP30X-BK', 'Piano portatil galardonado con motor de sonido SuperNATURAL Piano de Roland, teclado PHA-4 Standard de 88 teclas con tacto de marfil y conexion Bluetooth.', 749.00, 10, 6, 5, NULL, 4, 'archivos/20.jpg'),
('ES120 Portable Digital Piano', 'KAW-ES120-BK', 'Piano digital ligero con accion de teclado Responsive Hammer Compact (RHC), sonidos del piano de cola Shigeru Kawai SK-EX y amplificacion desarrollada con Onkyo.', 899.00, 10, 6, 8, NULL, 6, 'archivos/21.avif'),
('Privia PX-S1100 BK', 'CAS-PXS1100-BK', 'El piano digital de 88 teclas contrapesadas mas delgado del mundo. Panel superior tactil brillante con sensores capacitivos y motor de sonido AiR.', 699.95, 10, 6, 7, NULL, 7, 'archivos/22.jpg'),
('Minilogue XD Hybrid Synthesizer', 'KRG-MINILOG-XD', 'Sintetizador polifonico analogico de 4 voces con motor multiefectos digital de 32 bits, secuenciador de pasos de 16 pasos, arpegiador y 3er oscilador digital programable.', 649.99, 10, 7, 6, NULL, 1, 'archivos/23.png'),
('JU-06A Sound Module Boutique', 'ROL-JU06A', 'Sintetizador compacto en formato modulo que recrea fielmente el sonido clasico de los legendarios Juno-60 y Juno-106 en un solo equipo con filtro anal??gico.', 399.00, 10, 7, 5, NULL, 3, 'archivos/24.webp'),
('wavestate Wave Sequencing Synth', 'KRG-WAVESTATE', 'Sintetizador de secuenciacion de ondas Wave Sequencing 2.0 que ofrece transformaciones organicas complejas de sonido en tiempo real con 64 voces de polifonia.', 799.00, 10, 7, 6, NULL, 5, 'archivos/25.png'),
('GC1 SH2 Silent Grand Piano', 'YAM-GC1-SH2', 'Piano de cola completo de 161 cm de longitud que combina el tono resonante de la serie C de Yamaha con el sistema Silent SH2 para tocar en silencio con auriculares.', 24990.00, 10, 8, 1, NULL, 2, 'archivos/26.webp'),
('Model S Baby Grand Piano', 'STN-MODEL-S', 'El piano de cola mas compacto de Steinway (155 cm). Construido artesanalmente con armaz??n de hierro fundido, tapa armonica de abeto macizo y accion patente Steinway.', 69500.00, 10, 8, 9, NULL, 4, 'archivos/27.webp'),
('Vinilo Prog Rock Dark Side Edition 180g', 'VIN-PROG-DS', 'Edicion en disco de vinilo de 180 gramos remasterizado de album conceptual clasico de rock progresivo mundial. Incluye arte impreso de coleccionista.', 38.50, 10, 9, NULL, NULL, 1, 'archivos/28.jpg'),
('Vinilo Jazz Classics Kind Blue 180g', 'VIN-JAZZ-KB', 'Disco de vinilo audiofilo de 180 gramos prensado directamente desde las cintas analogicas originales de estudio. Clasico indiscutible del jazz modal.', 32.00, 10, 9, NULL, NULL, 6, 'archivos/29.jpg'),
('CD Audio Abbey Remastered Edition', 'CD-ABBEY-RM', 'Edicion especial en disco compacto con la mezcla estereo remasterizada digitalmente a partir de las cintas de sesion originales de estudio.', 19.99, 10, 10, NULL, NULL, 2, 'archivos/30.jpg'),
('CD Audio Pop Album Edition', 'CD-POP-ALBUM', 'Disco compacto original remasterizado del album pop mas vendido de la historia con sonido de alta fidelidad digital y libreto explicativo de canciones.', 14.99, 10, 10, NULL, NULL, 5, 'archivos/31.jpg'),
('Cassette Tape Rock Hits 90s Limited', 'CAS-ROCK-90', 'Edicion en cinta de cassette de audio de color transparente de album rock clasico de los a??os 90. Presentacion limitada en caja de metacrilato.', 18.00, 10, 11, NULL, NULL, 3, 'archivos/32.webp'),
('Cassette Tape Classic Hits Anthology', 'CAS-CLASSIC-HITS', 'Cassette clasico de alta calidad de cinta de cromo tipo II con grandes exitos de rock clasico en formato analogico retro.', 16.50, 10, 11, NULL, NULL, 7, 'archivos/33.webp'),
('Player Precision Bass 3-Color Sunburst', 'FEN-PL-PBASS-3TS', 'Bajo electrico de 4 cuerdas clasico con cuerpo de aliso, pastilla split-coil Player Series de alnico V, mastil de arce con perfil C moderno y diapason de palisandro.', 849.99, 10, 12, 2, NULL, 1, 'archivos/34.webp'),
('StingRay Special 4 H Jet Black', 'MM-STINGRAY4-BLK', 'Bajo electrico activo iconico con cuerpo ligero de fresno, pastilla humbucker de alnico neodimio, previo activo de 18 voltios con EQ de 3 bandas.', 2499.00, 10, 12, 10, NULL, 4, 'archivos/35.webp'),
('SR300EDX Soundgear Velvet Red', 'IBN-SR300EDX-VRD', 'Bajo ultra ergon??mico de 4 cuerdas con mastil delgado de 5 piezas de arce/nogal, pastillas duales PowerSpan Dual Coil y electronica de 3 bandas Ibanez Custom.', 399.99, 10, 12, 3, NULL, 6, 'archivos/36.png'),
('RockBass Corvette Basic 4 Nirvana Black', 'WRW-RBC-BASIC4', 'Bajo electrico activo de 4 cuerdas construido con cuerpo de aliso macizo, mastil atornillado de arce, pastillas pasivas MEC J/J y circuito activo MEC de 2 vias.', 799.00, 10, 12, 11, NULL, 2, 'archivos/37.webp'),
('Kingman Bass SCE Black V2', 'FEN-KINGMAN-BASS', 'Bajo electroacustico estilo dreadnought de caja profunda con pala estilo Jazz Bass, escala corta de 30 pulgadas, tapa de abeto macizo y previo Fishman.', 599.99, 10, 13, 2, NULL, 3, 'archivos/38.webp'),
('PCBE12MH Acoustic Bass Open Pore', 'IBN-PCBE12MH-OPN', 'Bajo acustico de escala corta (32 pulg) de cuerpo de caoba Grand Concert con acabado de poro abierto natural, pastilla bajo puente Ibanez y previo AEQ-2T.', 299.99, 10, 13, 3, NULL, 5, 'archivos/39.png'),
('Bass Multiple Effects GT-1B', 'BSS-GT1B', 'Pedalera multiefectos para bajo equipada con el motor de sonido de gama alta de BOSS, 90 tipos de efectos optimizados para bajo y pedal de expresion.', 229.00, 10, 14, 13, NULL, 7, 'archivos/40.jpg'),
('M80 Bass D.I. Distortion Pedal', 'MXR-M80-BASS', 'Caja directa y preamplificador anal??gico para bajo en formato pedal de aluminio. Cuenta con canales Clean y Distortion, Noise Gate y EQ de 3 bandas.', 169.99, 10, 14, 14, NULL, 1, 'archivos/41.webp'),
('MultiComp Studio Edition Bass Pedal', 'EBS-MULTICOMP', 'Pedal compresor analogico de doble banda de calidad de estudio dise??ado exclusivamente para guitarra baja con modos Tubesim, MultiBand y Normal.', 199.00, 10, 14, 12, NULL, 4, 'archivos/42.png'),
('Export EXX 5-Piece Drum Set Jet Black', 'PRL-EXX725S-JB', 'La bateria acustica mas vendida de la historia. Cascos de 6 capas de 7.5mm de alamo y caoba asiatica, sistema Opti-Loc y paquete de herrajes serie 830.', 899.00, 10, 15, 15, NULL, 2, 'archivos/43.jpg'),
('Imperialstar 22 5-Piece Complete Kit', 'TMA-IP52H6W-HBK', 'Bateria acustica completa construida con cascos de ??lamo 100% de 8mm y 6 capas, aros Accu-Tone y conjunto completo de platillos Meinl BCS incluidos.', 799.00, 10, 15, 16, NULL, 5, 'archivos/44.jpg'),
('Design Series 4-Piece Shell Pack Gloss', 'DW-DDLG2204-CL', 'Set de cascos profesionales de bateria fabricados con arce americano North American Hard Rock 100% con afinadores True-Pitch y parches Remo USA.', 1699.00, 10, 15, 17, NULL, 6, 'archivos/45.webp'),
('V-Drums TD-17KVX2 Electronic Set', 'ROL-TD17KVX2', 'Bateria electronica avanzada con pad de caja de malla PDX-12 de 12 pulgadas, platillo hi-hat flotante VH-10 y motor de sonido TD-17 V2 actualizado.', 1799.00, 10, 16, 5, NULL, 3, 'archivos/46.jpg'),
('Strike Pro Special Edition E-Drum', 'ALE-STRIKEPRO-SE', 'Bateria electronica de tama??o completo acustico con cascos de madera reales de 5 piezas, parche de bombo de 20 pulgadas y modulo Strike con 136 kits.', 2499.00, 10, 16, 37, NULL, 7, 'archivos/47.jpg'),
('D-790 Drum Throne Round', 'PRL-D790', 'Banqueta para baterista ajustable en altura mediante pasador deslizante con asiento redondo acolchado de vinilo y patas de doble perfil antideslizantes.', 79.99, 10, 17, 15, NULL, 1, 'archivos/48.jpg'),
('1st Chair Ergo-Rider Drum Throne', 'TMA-HT730B', 'Banqueta ergonomica hibrida de perfil tipo montura redonda que ofrece maxima libertad de movimiento para los muslos con ajuste de altura por rosca.', 189.99, 10, 17, 16, NULL, 4, 'archivos/49.jpg'),
('K Custom Dark Crash 18 Inch', 'ZIL-K0953', 'Platillo crash de 18 pulgadas fundido en aleacion B20 con martillado profundo K. Ofrece un sonido oscuro, seco y complejo con atenuacion rapida.', 369.95, 10, 18, 18, NULL, 2, 'archivos/50.jpg'),
('HHX Complex Promotional Cymbal Set', 'SAB-15005XCN', 'Set de platillos de bronce B20 martillados a mano que incluye Hi-Hats de 14 pulg, Crash de 16 y 18 pulg y Ride de 20 pulg.', 1099.00, 10, 18, 19, NULL, 5, 'archivos/51.png'),
('A Custom Hi-Hats 14 Inch Pair', 'ZIL-A20510', 'Pareja de hi-hats de 14 pulgadas fabricados con acabado brillante. Entregan un sonido de chick limpio, brillante y cortante con gran articulacion.', 399.95, 10, 18, 18, NULL, 3, 'archivos/52.webp'),
('AAX Medium Ride 20 Inch Brilliant', 'SAB-22012XB', 'Platillo ride de 20 pulgadas de bronce B20 de peso medio. Proporciona una respuesta de baqueta clara y brillante con una campana potente.', 339.00, 10, 18, 19, NULL, 6, 'archivos/53.webp'),
('Classic Model Conga 11 3/4 Oak', 'LP-LP559X-AW', 'Conga clasica de madera de roble de Siam de 30 pulgadas de altura con aros Comfort Curve II, parche de cuero natural y tensores de 5/16 pulgadas.', 549.00, 10, 19, 20, NULL, 1, 'archivos/54.avif'),
('Matador Wood Bongo Set Natural', 'LP-M201-AW', 'Juego de bongos tradicional de 7-1/4 y 8-5/8 pulgadas construido en roble de Siam con herrajes dorados/cromados recubiertos en polvo.', 229.00, 10, 19, 20, NULL, 4, 'archivos/55.webp'),
('Cajon Primero Box Acoustic Wood', 'PRL-PBC507', 'Cajon flamenco/peruano construido en MDF resistente con placa frontal de pino asiatico resonante y bordones de caja internos dobles.', 129.00, 10, 19, 15, NULL, 7, 'archivos/56.webp'),
('Compadre GCF Diatonic Accordion Black', 'HOH-COMPADRE-BLK', 'Acordeon diatonico de 3 hileras con 31 botones agudos, 12 botones de bajo y parrilla de resonancia abierta. Incluye correas textiles y funda gigante.', 799.00, 10, 20, 21, NULL, 2, 'archivos/57.webp'),
('Panther GCF Diatonic Accordion', 'HOH-PANTHER-GCF', 'Acordeon diatonico economico de 31 botones agudos y 12 botones de bajos con acabado negro mate y ca??as de afinacion tradicional norte??a.', 599.00, 10, 20, 21, NULL, 5, 'archivos/58.webp'),
('Prodige Bb Clarinet ABS Body', 'BUF-BC2541-5-0', 'Clarinete en Si bemol con cuerpo de resina ABS de alta durabilidad acabado efecto madera, zapatillas de cuero sint??tico y llaves niqueladas.', 690.00, 10, 21, 22, NULL, 3, 'archivos/59.jpg'),
('YCL-255 Standard Bb Clarinet', 'YAM-YCL255', 'Clarinete de resina ABS mate con dise??o de campana sin anillo de metal para menor peso, tudel de alpaca y mecanismo niquelado.', 769.00, 10, 21, 1, NULL, 6, 'archivos/60.jpg'),
('YFL-222 Student Flute Offset G', 'YAM-YFL222', 'Flauta travesera de llaves cerradas con mecanica de Sol desalineado (Offset G), cuerpo y cabeza de niquel-plata con ba??o de plata.', 849.00, 10, 22, 1, NULL, 1, 'archivos/61.webp'),
('JFL700E Student Flute Split E', 'JUP-JFL700E', 'Flauta travesera con plato cerrado de plata alemana con mecanismo de Mi mecanico (Split E), bisel de plata de ley 925 y muelles de acero.', 729.00, 10, 22, 40, NULL, 4, 'archivos/62.jpg'),
('YRS-24B Soprano Recorder Baroque', 'YAM-YRS24B', 'Flauta dulce soprano en Do con digitacion barroca fabricada en resina ABS de 3 piezas lavable. Instrumento escolar clasico.', 10.99, 10, 23, 1, NULL, 7, 'archivos/63.jpg'),
('Allegro 9508 Wood Soprano Recorder', 'HOH-9508', 'Flauta dulce soprano escolar de madera de peral seleccionada de una sola pieza con digitacion alemana que ofrece un timbre dulce y calido.', 34.50, 10, 23, 21, NULL, 2, 'archivos/64.jpg'),
('YAS-280 Student Alto Saxophone', 'YAM-YAS280', 'Saxof??n alto en Mi bemol dise??ado con tudel estilo 280 de respuesta facil, receptor de tudel mejorado y apoyo del pulgar ajustable.', 1499.00, 10, 24, 1, NULL, 3, 'archivos/65.webp'),
('SAS280 La Voix II Alto Saxophone', 'SLM-SAS280-GY', 'Saxo alto profesional con cuerpo de lat??n amarillo lacado en oro, campana grande ac??stica acampanada artesanalmente y zapatillas sinteticas estancas.', 2199.00, 10, 24, 23, NULL, 5, 'archivos/66.jpg'),
('JTS700 Tenor Saxophone Gold Lacquer', 'JUP-JTS700', 'Saxof??n tenor en Si bemol con cuerpo y llaves de lat??n lacado dorado, llave de Fa# agudo y muelles de aguja de acero azul.', 1749.00, 10, 24, 40, NULL, 1, 'archivos/67.webp'),
('TB301 Student Tenor Trombone', 'BCH-TB301', 'Trombon tenor en Si bemol con tuber??a de .500 pulgadas, campana de lat??n amarillo de 8 pulgadas y vara exterior de alpaca cromada.', 1189.00, 10, 25, 24, NULL, 6, 'archivos/68.jpg'),
('YSL-354 Standard Tenor Trombone', 'YAM-YSL354', 'Trombon tenor de vara ligera y balance de peso excelente. Posee campana de 8 pulg de laton amarillo y vara interior de alpaca niquelada.', 1299.00, 10, 25, 1, NULL, 4, 'archivos/69.jpg'),
('180S37 Stradivarius Bb Trumpet Silver', 'BCH-180S37-SLV', 'La trompeta profesional de referencia en orquestas. Campana #37 de una pieza martillada a mano, tuberia .459 pulg y acabado en plata pura.', 3395.00, 10, 26, 24, NULL, 2, 'archivos/70.jpg'),
('YTR-2330 Standard Bb Trumpet', 'YAM-YTR2330', 'Trompeta en Si bemol con campana de lat??n amarillo de dos piezas de peso equilibrado, pistones de monel y gatillo de afinacion en la 3ra bomba.', 699.00, 10, 26, 1, NULL, 7, 'archivos/71.jpg'),
('KA-15S Satin Mahogany Soprano Ukulele', 'KAL-KA15S', 'Ukelele soprano tradicional construido integramente en madera de caoba seleccionada con acabado satinado natural y cuerdas Aquila Super Nylgut.', 69.00, 10, 27, 25, NULL, 1, 'archivos/72.webp'),
('KA-C Concert Mahogany Ukulele', 'KAL-KAC-NAT', 'Ukelele tama??o concierto de cuerpo mas amplio de caoba que produce mas volumen y sonoridad grave que el soprano. Diapason de nogal indio.', 89.00, 10, 27, 25, NULL, 5, 'archivos/73.jpg'),
('Fullerton Telecaster Ukulele Butterscotch', 'FEN-FULL-TELE-UKE', 'Ukelele electroacustico formato concierto que recrea el cuerpo y la pala de una guitarra Fender Telecaster con preamplificador y afinador.', 219.99, 10, 27, 2, NULL, 3, 'archivos/74.webp'),
('Student II Violin Outfit 4/4', 'STE-1500-44', 'Violin de tama??o completo 4/4 tallado a mano en maderas macizas de abeto y arce con diapason de ebano autentico, arco de palo brasil y estuche duro.', 249.00, 10, 28, 26, NULL, 4, 'archivos/75.jpg'),
('V5SC Student Violin Outfit 4/4', 'YAM-V5SC44', 'Violin de iniciacion artesanal con tapa de abeto tallada, fondo y aros de arce, tirantes Wittner con 4 afinadores micro y acabado a mano.', 599.00, 10, 28, 1, NULL, 2, 'archivos/76.webp'),
('YSV104 Silent Violin Black', 'YAM-YSV104-BK', 'Violin silencioso de practica electronico que utiliza la tecnologia SRT Powered para simular la resonancia de un violin acustico real en auriculares.', 899.00, 10, 28, 1, NULL, 6, 'archivos/77.jpg'),
('ATH-M50x Professional Studio Monitor', 'AT-ATH-M50X', 'Auriculares de monitoreo profesional cerrados con transductores de gran apertura de 45 mm, imanes de neodimio, aislamiento acustico superior.', 149.00, 10, 29, 28, NULL, 1, 'archivos/78.jpg'),
('HD 280 Pro Closed Back Headphones', 'SEN-HD280PRO', 'Auriculares de monitoreo para DJ y estudio de alta atenuacion pasiva del ruido exterior (hasta 32dB), respuesta plana lineal y almohadillas reemplazables.', 99.95, 10, 29, 27, NULL, 4, 'archivos/79.jpg'),
('K240 Studio Semi-Open Headphones', 'AKG-K240-STD', 'Auriculares de dise??o semiabierto clasico para mezcla y masterizacion con transductores XXL con diafragma Varimotion patentado y conector XLR mini.', 79.00, 10, 29, 41, NULL, 7, 'archivos/80.webp'),
('SRH840A Professional Studio Headphones', 'SHR-SRH840A', 'Auriculares circumaurales cerrados optimizados para escucha critica en estudio con diafragmas de neodimio de 40 mm de respuesta adaptada.', 149.00, 10, 29, 29, NULL, 3, 'archivos/81.webp'),
('Rokit 5 G4 5-Inch Studio Monitor', 'KRK-RP5G4-NA', 'Monitor de estudio activo de 5 pulgadas con altavoces de Kevlar a juego en woofer y tweeter, pantalla LCD posterior con EQ DSP y guia de onda.', 179.00, 10, 30, 31, NULL, 2, 'archivos/82.webp'),
('LSD 305P MkII 5-Inch Powered Monitor', 'JBL-305PMKII', 'Monitor de estudio biamplificado activo de 82 vatios con guia de onda Image Control Waveguide patentada por JBL para una imagen estereo detallada.', 149.00, 10, 30, 30, NULL, 5, 'archivos/83.webp'),
('HS5 Powered Studio Monitor Black', 'YAM-HS5-BK', 'Monitor de referencia de estudio activo de campo cercano biamplificado de 70 vatios con el caracteristico woofer blanco de 5 pulgadas.', 199.99, 10, 30, 1, NULL, 6, 'archivos/84.webp'),
('SM58 Dynamic Vocal Microphone', 'SHR-SM58-LC', 'El microfono vocal dinamico cardioide legendario para directo. Filtro esf??rico antipop integrado, suspension pneumatica y respuesta calida.', 99.00, 10, 31, 29, NULL, 1, 'archivos/85.webp'),
('SM7B Vocal Dynamic Studio Microphone', 'SHR-SM7B', 'Microfono dinamico de cardioide con respuesta de frecuencia suave para musica, locucion y podcasting. Aislamiento contra zumbidos electromagn??ticos.', 399.00, 10, 31, 29, NULL, 4, 'archivos/86.webp'),
('SM57 Cardioid Dynamic Instrument Mic', 'SHR-SM57-LC', 'Microfono de instrumento versatil e imprescindible en estudios. Ideal para amplificadores de guitarra electrica, cajas de bateria y vientos.', 99.00, 10, 31, 29, NULL, 2, 'archivos/87.webp'),
('AT2020 Cardioid Condenser Mic', 'AT-AT2020', 'Microfono de condensador de estudio cardioide de diafragma de reducida masa de 16 mm de sonido transparente. Excelente nivel de presion sonora.', 99.00, 10, 31, 28, NULL, 6, 'archivos/88.jpg'),
('e 835 Handheld Dynamic Cardioid Mic', 'SEN-E835', 'Microfono dinamico de voz cardioide para escenarios con elevado rechazo a la realimentacion acustica (feedback) y cuerpo de metal pesado.', 99.95, 10, 31, 27, NULL, 3, 'archivos/89.webp'),
('Scarlett 2i2 4th Gen Audio Interface', 'FOC-SCARLETT-2I2-4G', 'Interfaz de audio USB-C de 2 entradas y 2 salidas con preamplificadores de ruido ultra bajo, conversores de rango dinamico de 120dB y modo Air.', 199.99, 10, 32, 32, NULL, 1, 'archivos/90.jpg'),
('Scarlett Solo 4th Gen USB Interface', 'FOC-SOLO-4G', 'Interfaz de audio compacta de 1 entrada de microfono XLR y 1 entrada de instrumento Hi-Z con amplificador de auriculares de alta fidelidad.', 139.99, 10, 32, 32, NULL, 5, 'archivos/91.webp'),
('Volt 276 USB Audio Interface', 'UA-VOLT-276', 'Interfaz de audio USB de 2 entradas con circuito de emulacion de preamplificador a tubos Vintage y compresor analogico integrado derivado del 1176.', 299.00, 10, 32, 33, NULL, 3, 'archivos/92.jpg'),
('Apollo Twin X DUO Heritage Edition', 'UA-APOLLO-TWIN-X', 'Interfaz Thunderbolt 3 de procesamiento DSP en tiempo real en formato sobremesa con 2 previos Unison y conversores A/D y D/A de alta gama.', 999.00, 10, 32, 33, NULL, 7, 'archivos/93.jpg'),
('Transit Series Electric Gig Bag Grey', 'GAT-GT-ELECTRIC-GRY', 'Funda acolchada tipo gig bag de alta proteccion para guitarra electrica con exterior de tela de nylon resistente al agua y acolchado de espuma de 20 mm.', 129.99, 10, 33, 34, NULL, 2, 'archivos/94.jpg'),
('GB-4G-BASS 4G Series Bass Gig Bag', 'GAT-GB4G-BASS', 'Funda acolchada para bajo electrico con acolchado de 20 mm en todos los lados, proteccion adicional de puente y pala y asas mochila.', 79.99, 10, 33, 34, NULL, 6, 'archivos/95.webp'),
('EXL110 Nickel Wound Regular Light 10-46', 'DAD-EXL110', 'Juego de 6 cuerdas para guitarra electrica entorchadas en niquel de calibre 10-46. Ofrecen un tono brillante caracteristico de larga duracion.', 7.49, 10, 34, 35, NULL, 1, 'archivos/96.webp'),
('Regular Slinky Nickel Wound 10-46', 'EB-2221', 'Las cuerdas de guitarra electrica mas famosas del mundo entorchadas con alambre de acero niquelado sobre nucleo de acero hexagonal.', 6.99, 10, 34, 36, NULL, 4, 'archivos/97.webp'),
('EJ16 Phosphor Bronze Light 12-53', 'DAD-EJ16', 'Juego de cuerdas para guitarra acustica en bronce fosforoso de calibre 12-53. Destacan por su calidez tonal equilibrada y timbre acustico rico.', 8.99, 10, 34, 35, NULL, 3, 'archivos/98.webp'),
('GC-DREAD ABS Dreadnought Guitar Case', 'GAT-GC-DREAD', 'Estuche rigido de plastico ABS de lujo moldeado exteriormente para guitarra acustica dreadnought con cenefa de aluminio de alta resistencia.', 149.99, 10, 35, 34, NULL, 5, 'archivos/99.jpg'),
('Deluxe Molded Strat Tele Case Butterscotch', 'FEN-DLX-MOLDED-CASE', 'Estuche rigido oficial de viaje moldeado militarmente con pestillos TSA para guitarras Fender Stratocaster o Telecaster con interior de felpa.', 219.99, 10, 35, 2, NULL, 7, 'archivos/100.webp');

-- =========================
-- PUESTOS: cargos de empleados
-- =========================
INSERT INTO puestos (nombre, sueldo) VALUES
('vendedor', 2000.00),
('encargado', 3000.00);

-- =========================
-- SUCURSALES: empresas/sucursales con acceso al panel empresa
-- Incluye sucursal demo 1234/1234
-- =========================
INSERT INTO sucursales (nombre, id_calle, usuario, contrasenia, cude, correo, telefono) VALUES
('Tienda Musical Central', NULL, '1234', '1234', '1234', 'tienda@demo.com', '1234');

-- =========================
-- CLIENTES: usuarios que pueden comprar
-- Incluye cliente demo 1234/1234
-- =========================
INSERT INTO clientes (nombre, apellido, dni, correo, contrasenia) VALUES
('Usuario', 'Demo', '1234', '1234', '1234'),
('Cliente', 'Prueba', '5678', '5678', '1234');

-- =========================
-- FORMAS DE PAGO: m?todos de pago disponibles
-- =========================
INSERT INTO formas_pago (forma, proveedora) VALUES
('efectivo', 'Tienda Musical'),
('tarjeta', 'Banco Demo'),
('transferencia', 'Banco Demo');

-- =========================
-- EMPLEADOS: personal de sucursales
-- =========================
INSERT INTO empleados (nombre, apellido, id_sucursal, id_puesto) VALUES
('Empleado', 'Demo', 1, 1);

-- =========================
-- VENTAS: registros de ventas/compras de ejemplo
-- =========================
INSERT INTO ventas (id_sucursal, id_cliente, id_forma, fecha, tipo, id_empleado, id_producto, cantidad, precio_total) VALUES
(1, 1, 1, '2026-11-20', 'web', 1, 1, 1, 159.99),
(1, 1, 2, '2026-11-25', 'web', 1, 6, 2, 459.98);
