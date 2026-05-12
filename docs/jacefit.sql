-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 12-05-2026 a las 10:57:28
-- Versión del servidor: 10.11.16-MariaDB-cll-lve
-- Versión de PHP: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `uqepgqcz_jacefit`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favoritos`
--

CREATE TABLE `favoritos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `favoritos`
--

INSERT INTO `favoritos` (`id`, `usuario_id`, `producto_id`, `fecha`) VALUES
(2, 13, 3, '2026-05-10 19:15:54'),
(3, 13, 4, '2026-05-10 19:15:55'),
(5, 17, 2, '2026-05-11 18:12:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `direccion` text DEFAULT NULL,
  `estado` enum('pendiente','enviado','entregado') DEFAULT 'pendiente',
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `total`, `direccion`, `estado`, `fecha`) VALUES
(1, 14, 134.96, 'General Emilio Villaescusa, 8-6aj, Port 3 Baj A, 8-6aj', 'pendiente', '2026-05-11 17:15:20'),
(2, 14, 79.98, 'General Emilio Villaescusa 13 Portal 5 1B', 'pendiente', '2026-05-11 17:16:13'),
(3, 14, 14.99, 'General Emilio Villaescusa, 8-6aj, Port 3 Baj A, 8-6aj', 'pendiente', '2026-05-11 17:30:49'),
(4, 17, 138.99, 'calle 31 wsanta', 'pendiente', '2026-05-11 18:46:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planes`
--

CREATE TABLE `planes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `duracion_dias` int(11) NOT NULL,
  `caracteristicas` text DEFAULT NULL,
  `activo` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `planes`
--

INSERT INTO `planes` (`id`, `nombre`, `precio`, `duracion_dias`, `caracteristicas`, `activo`) VALUES
(1, 'Mensual', 39.00, 30, 'Uso de vestuarios y duchas.|Sin permanencia: Cancela cuando quieras.|Rutina de Inicio: Guía básica para tu primer día.|Evaluación física inicial gratuita.|Acceso exclusivo a nuestra comunidad.', 1),
(2, 'Trimestral', 99.00, 90, 'Todo lo del Plan Mensual.|Acceso a 3 clases grupales por semana (Yoga, HIIT, Boxeo).|1 sesión de asesoría nutricional básica al mes.|Descuento del 10% en suplementación en nuestra tienda.', 1),
(3, 'Anual', 400.00, 365, 'Acceso Total 24/7 (o en horario extendido).|Clases particulares personalizadas (2 sesiones al mes incluidas).|Acceso ilimitado a Zona de Recuperación (Sauna/Masaje).|Plan de entrenamiento a medida actualizado mensualmente.', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `marca` varchar(100) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `mas_informacion` text DEFAULT NULL,
  `ingredientes` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `categoria` enum('suplementos','material') NOT NULL,
  `stock` int(11) DEFAULT 0,
  `activo` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `marca`, `precio`, `descripcion`, `mas_informacion`, `ingredientes`, `imagen`, `categoria`, `stock`, `activo`) VALUES
(1, 'Proteína Whey Isolate', 'Optimum Nutrition', 39.99, 'Proteína whey isolate de alta calidad, ideal para la recuperación muscular después del entrenamiento.', '<p><strong>Formato:</strong> Polvo</p><p><strong>Peso:</strong> 907g (2 lbs)</p><p><strong>Sabores disponibles:</strong> Chocolate, Vainilla, Fresa</p><p><strong>Porciones por contenedor:</strong> 30</p>', '<p><strong>Ingredientes principales:</strong> Proteína de suero de leche isolate, Lecitina de girasol, Aromas naturales, Edulcorantes naturales.</p><p><strong>Información nutricional por 100g:</strong></p><p>Calorías: 375 kcal | Proteínas: 90g | Carbohidratos: 2g | Grasas: 1.5g</p>', 'imagenes/proteinawhey.webp', 'suplementos', 50, 1),
(2, 'Creatina Monohidrato', 'MyProtein', 29.99, 'Creatina monohidrato pura para aumentar el rendimiento en ejercicios de alta intensidad.', '<p><strong>Formato:</strong> Polvo</p><p><strong>Peso:</strong> 500g</p><p><strong>Porciones por contenedor:</strong> 100</p>', '<p><strong>Ingredientes principales:</strong> Monohidrato de creatina 100% puro.</p><p><strong>Información nutricional por 100g:</strong></p><p>Calorías: 0 kcal | Proteínas: 0g | Carbohidratos: 0g | Grasas: 0g</p>', 'imagenes/creatina.webp', 'suplementos', 60, 1),
(3, 'BCAA Recovery', 'Scivation', 34.99, 'Aminoácidos ramificados para mejorar la recuperación muscular y reducir el cansancio.', '<p><strong>Formato:</strong> Polvo</p><p><strong>Peso:</strong> 350g</p><p><strong>Sabores disponibles:</strong> Sandía, Uva, Mango</p><p><strong>Porciones por contenedor:</strong> 30</p>', '<p><strong>Ingredientes principales:</strong> L-Leucina, L-Isoleucina, L-Valina, Vitamina B6, Aromas naturales.</p><p><strong>Información nutricional por 100g:</strong></p><p>Calorías: 50 kcal | Proteínas: 12g | Carbohidratos: 0g | Grasas: 0g</p>', 'imagenes/aminoacidos.webp', 'suplementos', 45, 1),
(4, 'Pre-Entreno NitraVolt', 'C4', 39.99, 'Pre-entreno de alta intensidad para maximizar tu energía y concentración durante el entrenamiento.', '<p><strong>Formato:</strong> Polvo</p><p><strong>Peso:</strong> 300g</p><p><strong>Sabores disponibles:</strong> Frutas del bosque, Lima, Naranja</p><p><strong>Porciones por contenedor:</strong> 30</p>', '<p><strong>Ingredientes principales:</strong> Beta-Alanina, Cafeína, Creatina, Citrulina, Vitamina C.</p><p><strong>Información nutricional por 100g:</strong></p><p>Calorías: 45 kcal | Proteínas: 2g | Carbohidratos: 8g | Grasas: 0g</p>', 'imagenes/preentreno.webp', 'suplementos', 40, 1),
(5, 'Omega 3 Fish Oil', 'NOW Foods', 19.99, 'Ácidos grasos esenciales omega 3 para la salud cardiovascular y reducción de la inflamación.', '<p><strong>Formato:</strong> Cápsulas blandas</p><p><strong>Cantidad:</strong> 200 cápsulas</p><p><strong>Dosis recomendada:</strong> 2 cápsulas al día</p>', '<p><strong>Ingredientes principales:</strong> Aceite de pescado concentrado, EPA 360mg, DHA 240mg, Vitamina E.</p><p><strong>Información nutricional por cápsula:</strong></p><p>Calorías: 10 kcal | Grasas totales: 1g | Omega 3: 600mg</p>', 'imagenes/omega3.webp', 'suplementos', 80, 1),
(6, 'Multivitamínico Sport', 'Optimum Nutrition', 24.99, 'Complejo multivitamínico especialmente formulado para deportistas con vitaminas y minerales esenciales.', '<p><strong>Formato:</strong> Tabletas</p><p><strong>Cantidad:</strong> 180 tabletas</p><p><strong>Dosis recomendada:</strong> 3 tabletas al día con las comidas</p>', '<p><strong>Ingredientes principales:</strong> Vitamina A, C, D, E, K, Complejo B, Zinc, Magnesio, Hierro, Calcio.</p><p><strong>Información nutricional por dosis:</strong></p><p>Vitamina C: 250mg | Vitamina D: 1000 UI | Magnesio: 200mg | Zinc: 15mg</p>', 'imagenes/multivitaminico.webp', 'suplementos', 70, 1),
(7, 'Esterilla Yoga Pro', 'Gaiam', 39.99, 'Esterilla antideslizante de alta densidad para yoga, pilates y ejercicios en el suelo.', '<p><strong>Material:</strong> TPE ecológico</p><p><strong>Medidas:</strong> 183cm x 61cm x 6mm</p><p><strong>Colores disponibles:</strong> Morado, Negro, Azul</p><p><strong>Peso:</strong> 1.2kg</p>', NULL, 'imagenes/esterilla.webp', 'material', 30, 1),
(8, 'Mancuernas Ajustables 20kg', 'Bowflex', 89.99, 'Par de mancuernas ajustables de 2kg a 20kg, perfectas para entrenar en casa.', '<p><strong>Material:</strong> Acero con recubrimiento de goma</p><p><strong>Peso máximo:</strong> 20kg por mancuerna</p><p><strong>Ajuste:</strong> Sistema de selector rápido</p><p><strong>Incluye:</strong> Soporte de almacenamiento</p>', NULL, 'imagenes/mancuernas.webp', 'material', 20, 1),
(9, 'Cuerda de Saltar Pro', 'Rogue', 24.99, 'Cuerda de saltar de acero trenzado con mangos ergonómicos para crossfit y boxeo.', '<p><strong>Material:</strong> Cable de acero trenzado</p><p><strong>Longitud:</strong> Ajustable hasta 3m</p><p><strong>Mangos:</strong> Aluminio con grip antideslizante</p><p><strong>Velocidad:</strong> Alta velocidad para dobles</p>', NULL, 'imagenes/cuerda.webp', 'material', 50, 1),
(10, 'Guantes Entrenamiento', 'Nike', 29.99, 'Guantes de entrenamiento con protección en palmas y muñequera integrada para levantamiento de pesas.', '<p><strong>Material:</strong> Cuero sintético y neopreno</p><p><strong>Tallas disponibles:</strong> S, M, L, XL</p><p><strong>Cierre:</strong> Velcro ajustable</p><p><strong>Protección:</strong> Palma acolchada doble capa</p>', NULL, 'imagenes/guantes.webp', 'material', 35, 1),
(11, 'Camiseta Técnica Dry-Fit', 'Adidas', 34.99, 'Camiseta técnica de entrenamiento con tecnología de absorción de sudor y secado rápido.', '<p><strong>Material:</strong> 100% Poliéster reciclado</p><p><strong>Tallas disponibles:</strong> XS, S, M, L, XL, XXL</p><p><strong>Colores:</strong> Negro, Blanco, Azul, Rojo</p><p><strong>Tecnología:</strong> Climalite moisture-wicking</p>', NULL, 'imagenes/camiseta.webp', 'material', 60, 1),
(12, 'Banda Elástica Resistencia', 'TheraBand', 14.99, 'Set de bandas elásticas de resistencia progresiva para tonificación y rehabilitación muscular.', '<p><strong>Material:</strong> Látex natural</p><p><strong>Niveles:</strong> Pack de 3 resistencias (suave, media, fuerte)</p><p><strong>Longitud:</strong> 150cm cada banda</p><p><strong>Uso:</strong> Tonificación, rehabilitación, yoga</p>', NULL, 'imagenes/bandas.webp', 'material', 55, 1),
(13, 'Glutamina Pura', 'Scitec Nutrition', 22.99, 'Glutamina en polvo para mejorar la recuperación muscular y reforzar el sistema inmune.', '<p><strong>Formato:</strong> Polvo</p><p><strong>Peso:</strong> 300g</p><p><strong>Porciones por contenedor:</strong> 60</p><p><strong>Dosis recomendada:</strong> 5g después del entrenamiento</p>', '<p><strong>Ingredientes principales:</strong> L-Glutamina 100% pura.</p><p><strong>Información nutricional por 5g:</strong></p><p>Calorías: 0 kcal | Proteínas: 0g | Carbohidratos: 0g | Grasas: 0g</p>', 'imagenes/glutamina.webp', 'suplementos', 55, 1),
(14, 'Proteína Vegana', 'MyProtein', 44.99, 'Proteína 100% vegetal a base de guisante y arroz, ideal para dietas veganas y vegetarianas.', '<p><strong>Formato:</strong> Polvo</p><p><strong>Peso:</strong> 1kg</p><p><strong>Sabores disponibles:</strong> Chocolate, Vainilla, Natural</p><p><strong>Porciones por contenedor:</strong> 40</p>', '<p><strong>Ingredientes principales:</strong> Proteína de guisante, Proteína de arroz, Cacao en polvo, Edulcorante natural.</p><p><strong>Información nutricional por 100g:</strong></p><p>Calorías: 380 kcal | Proteínas: 80g | Carbohidratos: 5g | Grasas: 4g</p>', 'imagenes/proteina.webp', 'suplementos', 40, 1),
(15, 'Rodillo Foam Roller', 'TriggerPoint', 32.99, 'Rodillo de espuma de alta densidad para masaje muscular y recuperación después del entrenamiento.', '<p><strong>Material:</strong> Espuma EVA de alta densidad</p><p><strong>Medidas:</strong> 33cm x 14cm</p><p><strong>Colores disponibles:</strong> Negro, Azul, Naranja</p><p><strong>Uso:</strong> Masaje miofascial, calentamiento, recuperación</p>', NULL, 'imagenes/rodillo.webp', 'material', 40, 1),
(16, 'Botella Térmica Sport', 'Hydro Flask', 27.99, 'Botella térmica de acero inoxidable que mantiene las bebidas frías 24h y calientes 12h.', '<p><strong>Material:</strong> Acero inoxidable 18/8</p><p><strong>Capacidad:</strong> 750ml</p><p><strong>Colores disponibles:</strong> Negro, Blanco, Azul, Verde</p><p><strong>Tecnología:</strong> Doble pared al vacío TempShield</p>', NULL, 'imagenes/botella.webp', 'material', 45, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `direccion` text DEFAULT NULL,
  `rol` enum('cliente','admin') DEFAULT 'cliente',
  `plan_id` int(11) DEFAULT 0,
  `fecha_reg` timestamp NULL DEFAULT current_timestamp(),
  `codigo_postal` varchar(10) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `provincia` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellidos`, `email`, `telefono`, `password`, `direccion`, `rol`, `plan_id`, `fecha_reg`, `codigo_postal`, `ciudad`, `provincia`) VALUES
(1, 'Elena', 'Voloshyn', 'helen.vv95@gmail.com', '627026419', '$2y$10$GEc.DPPn23UnCDWYgAVY1.cRR0mYJARB1U7vLuBJ/JQG5/f3JLLJK', NULL, 'cliente', 0, '2026-04-23 09:28:48', NULL, NULL, NULL),
(7, 'Javier', 'Martinez Martinez', 'javiercoc23@gmail.com', '673760125', '$2y$10$/lxKbwOgA0el.IOkj99Ovuh6pCWp4UBJknliasQaH2x5ZI.hvwmo2', NULL, 'cliente', 0, '2026-04-28 16:46:30', NULL, NULL, NULL),
(13, 'user1', 'user1', 'user1@gmail.com', '123456789', '$2y$10$T9z/4YyAXiOmSiBsGuD/X.Lcd.prw2N24gnS20TGasqv0Tx.tjxsO', NULL, 'cliente', 3, '2026-05-10 11:00:58', NULL, NULL, NULL),
(14, 'user2', 'user2', 'user2@gmail.com', '123456789', '$2y$10$TDgbWJyaMTM2Axor5YUMEeUTdz.ihEZ2cdAFvvMI9dMT1HdGPZWBC', NULL, 'cliente', 1, '2026-05-10 11:05:24', NULL, NULL, NULL),
(15, 'Admin', 'JaceFit', 'admin@jacefit.com', NULL, '$2y$10$FFF3HZ4qblF0Qg9n7vSnRuxApEq4kAIsGcVgZAq/M0zRhc63.WzDq', NULL, 'admin', 0, '2026-05-11 15:16:13', NULL, NULL, NULL),
(16, 'cristian', 'sch', 'user6@gmail.com', '643454784', '$2y$10$KhR1PQ2jTCg/Pnf2YgHHLuGp4X0J0.N/8BB9/n2.omM/9EzCoMK9i', NULL, 'cliente', 0, '2026-05-11 18:03:24', NULL, NULL, NULL),
(17, 'Pepe', 'Pepito', 'pepe@gmail.com', '643454784', '$2y$10$VHrQEPRjg.S6M1ZKvaJ2oOPDY5HBIIyA3Z7nZHLYEXXLDaLQG7b0S', NULL, 'cliente', 1, '2026-05-11 18:11:41', NULL, NULL, NULL),
(18, '6', '6', '6@gmail.com', '123456789', '$2y$10$Cultxv67YQu9gViZtKPd3erMMxrfz7Gs8z6kDoQV2RezwpzlbEGf.', NULL, 'cliente', 0, '2026-05-11 23:16:36', NULL, NULL, NULL),
(19, 'javier', 'martinez', 'quillocarlo@gmail.com', '673760125', '$2y$10$I2ML5ieGiX.h0MBN5km6Out0836f9FH34k7DAY1zBHT2/CK85zvZ2', '', 'cliente', 2, '2026-05-12 09:28:23', '', '', '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`,`producto_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `planes`
--
ALTER TABLE `planes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `planes`
--
ALTER TABLE `planes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `favoritos`
--
ALTER TABLE `favoritos`
  ADD CONSTRAINT `favoritos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favoritos_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
