DROP DATABASE IF EXISTS `amorticolombia`;
create database amorticolombia;
use amorticolombia;

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `items`
--

INSERT INTO `items` (`id`, `nombre`, `imagen`, `descripcion`, `precio`, `stock`) VALUES
(1, 'Amortiguador AKT TTR 150 Monoshock GX', 'amortiguador1_1.png', 'Los amortiguadores GX te ofrecen una garantía y respaldo incomparable. Diseñados con los más altos estándares de calidad, estos amortiguadores han sido creados para brindarte resistencia a un precio asequible . Experimenta un viaje suave y sin preocupaciones mientras los amortiguadores GX absorben todas las imperfecciones del camino. Obtén un mayor control, estabilidad, confort y seguridad en cada trayecto. Estos amortiguadores mantienen tus ruedas en contacto constante con el asfalto, logrando un comportamiento estable y seguro para tu moto.\r\n\r\nPresentación: (Unidad)\r\nMedidas: A: Largo; 32.5cm. B: Distancia al centro; 29.5cm. C: Orificio superior; 1.2cm. D: Orificio inferior; 1.2cm. E: Diámetro del resorte; 1.25cm.\r\n Repuestos tipo original a precios de genérico. ', 172600.00, 468),
(2, 'Amortiguador AKT 110S Everestt', 'amortiguador2_1.png', 'Los amortiguadores Everestt para moto, la opción perfecta que combina calidad y precio inigualable. Con un amplio portafolio diseñado para brindar seguridad, durabilidad y economía, nuestros amortiguadores son la elección preferida de todo motociclista.\r\n\r\nAdemás, para brindarte una mayor tranquilidad, ofrecemos garantía de fabricante en nuestros amortiguadores. Esto demuestra nuestro compromiso con la calidad y nuestra confianza en la durabilidad y fiabilidad de nuestros productos.\r\n\r\nPresentación: (Par)', 93600.00, 179),
(3, 'Amortiguador AX 100 Everestt', 'amortiguador3_1.png', 'Los amortiguadores Everestt para moto, la opción perfecta que combina calidad y precio inigualable. Con un amplio portafolio diseñado para brindar seguridad, durabilidad y economía, nuestros amortiguadores son la elección preferida de todo motociclista.\r\n\r\nAdemás, para brindarte una mayor tranquilidad, ofrecemos garantía de fabricante en nuestros amortiguadores. Esto demuestra nuestro compromiso con la calidad y nuestra confianza en la durabilidad y fiabilidad de nuestros productos.\r\n\r\nPresentación: (Par)', 101600.00, 485),
(4, 'Amortiguador AKT RTX 150 Monoshock GX Motor', 'amortiguador4_1.png', 'Los amortiguadores GX te ofrecen una garantía y respaldo incomparable. Diseñados con los más altos estándares de calidad, estos amortiguadores han sido creados para brindarte resistencia a un precio asequible . Experimenta un viaje suave y sin preocupaciones mientras los amortiguadores GX absorben todas las imperfecciones del camino. Obtén un mayor control, estabilidad, confort y seguridad en cada trayecto. Estos amortiguadores mantienen tus ruedas en contacto constante con el asfalto, logrando un comportamiento estable y seguro para tu moto.\r\n\r\nPresentación: (Unidad)\r\nMedidas: A: Largo; 30cm. B: Distancia al centro; 27cm. C: Orificio superior; 1cm. D: Orificio inferior; 1.2cm. E: Diámetro del resorte; 1.2cm.\r\n Repuestos tipo original a precios de genérico. ', 170900.00, 179),
(5, 'Amortiguador BWS 125 GX', 'amortiguador5_1.png', 'Los amortiguadores GX te ofrecen una garantía y respaldo incomparable. Diseñados con los más altos estándares de calidad, estos amortiguadores han sido creados para brindarte resistencia a un precio asequible . Experimenta un viaje suave y sin preocupaciones mientras los amortiguadores GX absorben todas las imperfecciones del camino. Obtén un mayor control, estabilidad, confort y seguridad en cada trayecto. Estos amortiguadores mantienen tus ruedas en contacto constante con el asfalto, logrando un comportamiento estable y seguro para tu moto.\r\n\r\nPresentación: (Par)\r\nMedidas: A: Largo; 38.8cm. B: Distancia al centro; 36cm. C: Orificio superior; 1cm. D: Orificio inferior; 0.85cm. E: Diámetro del resorte; 0.65cm.\r\n *Todos nuestros amortiguadores con aire son de lujo*', 196600.00, 706),
(6, 'Amortiguador XTZ 125 Monoshock GX', 'amortiguador6_1.png', 'Los amortiguadores GX te ofrecen una garantía y respaldo incomparable. Diseñados con los más altos estándares de calidad, estos amortiguadores han sido creados para brindarte resistencia a un precio asequible . Experimenta un viaje suave y sin preocupaciones mientras los amortiguadores GX absorben todas las imperfecciones del camino. Obtén un mayor control, estabilidad, confort y seguridad en cada trayecto. Estos amortiguadores mantienen tus ruedas en contacto constante con el asfalto, logrando un comportamiento estable y seguro para tu moto.\r\n\r\nPresentación: (Unidad)\r\nMedidas: A: Largo; 35.5cm. B: Distancia al centro; 32cm. C: Orificio superior; 1.2cm. D: Orificio inferior; 1.2cm. E: Diámetro del resorte; 1.28cm.\r\n Repuestos tipo original a precios de genérico. ', 181900.00, 604),
(7, 'Amortiguador rojo FZ 16/FZ 2.0 Monoshock GX Motor', 'amortiguador7_1.png', 'Los amortiguadores GX te ofrecen una garantía y respaldo incomparable. Diseñados con los más altos estándares de calidad, estos amortiguadores han sido creados para brindarte resistencia a un precio asequible . Experimenta un viaje suave y sin preocupaciones mientras los amortiguadores GX absorben todas las imperfecciones del camino. Obtén un mayor control, estabilidad, confort y seguridad en cada trayecto. Estos amortiguadores mantienen tus ruedas en contacto constante con el asfalto, logrando un comportamiento estable y seguro para tu moto.\r\n\r\nPresentación: (Unidad)\r\nMedidas: A: Largo; 32.5cm. B: Distancia al centro; 29.5cm. C: Orificio superior; 1.2cm. D: Orificio inferior; 1.2cm. E: Diámetro del resorte; 1.3cm.\r\n Repuestos tipo original a precios de genérico. ', 164600.00, 1709),
(8, 'Amortiguador XTZ 125 Monoshock Yahosuka', 'amortiguador8_1.png', 'Amortiguadores Yahosuka elaborados con productos de excelente calidad .Una marca con mas de 15 años de experiencia en el mercado, su compromiso con la innovación nos ha llevado a desarrollar productos exclusivos, económicos, resistentes y con garantía total.\r\n\r\nPresentación: (Unidad)', 175600.00, 863),
(9, 'Amortiguador CB 110 Yahosuka', 'amortiguador9_1.png', 'Amortiguadores Yahosuka elaborados con productos de excelente calidad .Una marca con mas de 15 años de experiencia en el mercado, su compromiso con la innovación nos ha llevado a desarrollar productos exclusivos, económicos, resistentes y con garantía total.\r\n\r\nPresentación: (Par)', 91600.00, 506);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('1','2') NOT NULL COMMENT '1: Usuario, 2: Administrador',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'duban alejandro', 'arias bejarano', 'dubanarias073@gmail.com', '$2y$10$dD53pzpSdknB31AM9grMs.hpmUG1.AkWZV3ntHh7LWfu/876.kROi', '2', '2025-10-19 04:18:54', '2025-10-19 04:18:54');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;