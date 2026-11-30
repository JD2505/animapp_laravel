-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 02:55:48
-- Versión del servidor: 10.11.16-MariaDB
-- Versión de PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `animapp_db`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_programar_visita_adopcion` (IN `p_solicitud_id` INT, IN `p_encargado_id` INT, IN `p_fecha_visita` DATETIME)   BEGIN
    UPDATE solicitudes_adopcion 
    SET encargado_visita_id = p_encargado_id, 
        fecha_visita = p_fecha_visita, 
        estado_adopcion = 'Visita Programada'
    WHERE id = p_solicitud_id;
    
    SELECT 'Visita domiciliaria programada y asignada correctamente' AS resultado;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_registrar_cita` (IN `p_cliente_id` INT, IN `p_mascota_id` INT, IN `p_tipo_servicio` VARCHAR(100), IN `p_fecha_cita` DATETIME)   BEGIN
    INSERT INTO citas (cliente_id, mascota_id, tipo_servicio, fecha_cita, estado)
    VALUES (p_cliente_id, p_mascota_id, p_tipo_servicio, p_fecha_cita, 'Pendiente');
    
    SELECT 'Cita registrada exitosamente' AS mensaje, LAST_INSERT_ID() AS id_cita_generada;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `mascota_id` int(11) DEFAULT NULL,
  `mascota_cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `veterinario_id` int(11) DEFAULT NULL,
  `tipo_servicio` varchar(100) NOT NULL,
  `fecha_cita` datetime NOT NULL,
  `estado` enum('Pendiente','Confirmada','Completada','Cancelada','No Asistio') DEFAULT 'Pendiente',
  `observaciones_clinicas` text DEFAULT NULL,
  `motivo_cancelacion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `cliente_id`, `mascota_id`, `mascota_cliente_id`, `veterinario_id`, `tipo_servicio`, `fecha_cita`, `estado`, `observaciones_clinicas`, `motivo_cancelacion`) VALUES
(5, 3, NULL, 1, NULL, 'Consulta Médica - Radiografía (Rayos X)', '2026-12-03 15:51:00', 'Pendiente', NULL, NULL),
(6, 3, NULL, 1, NULL, 'Vacunación y Desparasitación', '2026-11-29 14:54:00', 'Pendiente', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historias_clinicas`
--

CREATE TABLE `historias_clinicas` (
  `id` int(11) NOT NULL,
  `cita_id` int(11) NOT NULL,
  `mascota_id` int(11) NOT NULL,
  `veterinario_id` int(11) NOT NULL,
  `diagnostico` text NOT NULL,
  `tratamiento` text NOT NULL,
  `vacunas_aplicadas` text DEFAULT NULL,
  `estado_historia` enum('Abierta','Finalizada') DEFAULT 'Finalizada',
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `nombre_mascota` varchar(60) NOT NULL,
  `especie` enum('Perro','Gato','Conejo','Otro') NOT NULL,
  `raza` varchar(50) DEFAULT 'Mestizo',
  `edad_aproximada` varchar(30) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `estado_adopcion` enum('Disponible','En Proceso','Adoptado') DEFAULT 'Disponible',
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id`, `cliente_id`, `nombre_mascota`, `especie`, `raza`, `edad_aproximada`, `imagen`, `descripcion`, `estado_adopcion`, `fecha_registro`) VALUES
(7, 1, 'Rocky', 'Perro', 'Golden Criollo', '2 años', 'img/logo.jpeg', 'Muy noble, convive bien con niños y otros perros. Vacunado, desparasitado y esterilizado.', 'Disponible', '2026-11-25 00:00:00'),
(8, 1, 'Mía', 'Gato', 'Siamés Mestizo', '8 meses', 'img/logo.jpeg', 'Juguetona, usa arenero perfectamente y está lista para un hogar tranquilo.', 'Disponible', '2026-11-25 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas_clientes`
--

CREATE TABLE `mascotas_clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `nombre_mascota` varchar(100) NOT NULL,
  `especie` varchar(50) NOT NULL,
  `raza` varchar(80) DEFAULT NULL,
  `edad_aproximada` varchar(60) DEFAULT NULL,
  `sexo` varchar(20) DEFAULT NULL,
  `peso_kg` decimal(5,2) DEFAULT NULL,
  `origen` varchar(40) NOT NULL DEFAULT 'Propia',
  `estado` varchar(30) NOT NULL DEFAULT 'Activa',
  `motivo_inactivacion` varchar(180) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mascotas_clientes`
--

INSERT INTO `mascotas_clientes` (`id`, `cliente_id`, `nombre_mascota`, `especie`, `raza`, `edad_aproximada`, `sexo`, `peso_kg`, `origen`, `estado`, `motivo_inactivacion`, `imagen`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 3, 'Mailo', 'Perro', 'criollo', '2 años', 'Macho', 4.50, 'Propia', 'Activa', NULL, NULL, 'esterilizado', '2026-11-27 22:50:32', '2026-11-27 22:50:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_23_010352_add_gestion_and_adopcion_scoring_tables', 1),
(5, '2026_11_27_170958_create_mascotas_clientes_table', 2),
(6, '2026_11_27_175249_make_mascota_id_nullable_in_citas_table', 3),
(7, '2026_11_30_005308_add_estado_to_mascotas_clientes_and_observaciones_to_citas', 4),
(8, '2026_11_30_010845_create_ventas_tienda_table', 5),
(9, '2026_11_30_011958_add_datos_personales_to_usuarios_table', 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `leido` tinyint(1) DEFAULT 0,
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock_actual` int(11) NOT NULL DEFAULT 0,
  `stock_minimo` int(11) NOT NULL DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `categoria`, `imagen`, `descripcion`, `precio`, `stock_actual`, `stock_minimo`) VALUES
(1, 'Concentrado Dog Chow Adultos 8kg', 'Alimentos', 'img/producto_dogchow.jpg', 'Nutrición completa con prebióticos para perros adultos de raza mediana y grande.', 89000.00, 18, 5),
(2, 'Alimento Húmedo Felix Salmón 85g', 'Alimentos', 'img/producto_felix.jpg', 'Trocitos en salsa ideales para gatos adultos exigentes.', 4800.00, 40, 10),
(3, 'Antipulgas NexGard 10-25kg', 'Medicamentos', 'img/producto_nexgard.jpg', 'Tableta masticable mensual contra pulgas y garrapatas.', 54000.00, 12, 4),
(4, 'Desparasitante Total Canino x 2 Tab', 'Medicamentos', 'img/producto_desparasitante.jpg', 'Amplio espectro contra parásitos internos en perros.', 24500.00, 15, 5),
(5, 'Cama Ortopédica Acolchada M', 'Accesorios', 'img/producto_cama.jpg', 'Espuma de memoria lavable para descanso articular.', 115000.00, 6, 2),
(6, 'Shampoo Hipoalergénico Avena 500ml', 'Higiene', 'img/producto_shampoo.jpg', 'Limpieza suave para pieles sensibles y brillo natural.', 29000.00, 12, 4);

--
-- Disparadores `productos`
--
DELIMITER $$
CREATE TRIGGER `trg_validar_stock_producto` BEFORE INSERT ON `productos` FOR EACH ROW BEGIN
    IF NEW.stock_actual < 0 THEN
        SET NEW.stock_actual = 0;
    END IF;
    IF NEW.stock_minimo < 0 THEN
        SET NEW.stock_minimo = 0;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE `reportes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `titulo` varchar(255) NOT NULL,
  `tipo_reporte` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `autor_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_adopcion`
--

CREATE TABLE `solicitudes_adopcion` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `mascota_id` int(11) NOT NULL,
  `puntaje` int(11) NOT NULL DEFAULT 0,
  `resultado_evaluacion` varchar(255) NOT NULL DEFAULT 'Pendiente',
  `respuestas_detalle` text DEFAULT NULL,
  `fecha_solicitud` datetime DEFAULT current_timestamp(),
  `estado_adopcion` enum('En Revisión','Visita Programada','Visita Evaluada','Aprobada','Rechazada','Finalizada') DEFAULT 'En Revisión',
  `fecha_visita` datetime DEFAULT NULL,
  `encargado_visita_id` int(11) DEFAULT NULL,
  `observaciones_visita` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `solicitudes_adopcion`
--
DELIMITER $$
CREATE TRIGGER `trg_finalizar_adopcion_mascota` AFTER UPDATE ON `solicitudes_adopcion` FOR EACH ROW BEGIN
    IF NEW.estado_adopcion = 'Finalizada' THEN
        UPDATE mascotas 
        SET cliente_id = NEW.cliente_id, estado_adopcion = 'Adoptado' 
        WHERE id = NEW.mascota_id;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_notificar_programacion_visita` AFTER UPDATE ON `solicitudes_adopcion` FOR EACH ROW BEGIN
    IF OLD.estado_adopcion = 'En Revisión' AND NEW.estado_adopcion = 'Visita Programada' THEN
        INSERT INTO notificaciones (usuario_id, titulo, mensaje)
        VALUES (
            NEW.cliente_id,
            'Visita Domiciliaria Programada',
            CONCAT('Tu visita para la solicitud de adopción ha sido programada para el día: ', NEW.fecha_visita)
        );
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo_documento` varchar(20) DEFAULT NULL,
  `numero_documento` varchar(30) DEFAULT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','veterinario','auxiliar','cliente') NOT NULL DEFAULT 'cliente',
  `archivo_soporte` varchar(255) DEFAULT NULL,
  `estado_cuenta` enum('activo','pendiente_aprobacion','rechazado') NOT NULL DEFAULT 'activo',
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `tipo_documento`, `numero_documento`, `telefono`, `fecha_nacimiento`, `correo`, `password`, `rol`, `archivo_soporte`, `estado_cuenta`, `fecha_registro`) VALUES
(1, 'Jowerd David Forero Ojeda (Admin)', NULL, NULL, NULL, NULL, 'jowerdojeda25@gmail.com', '$2y$12$6e.HEOL.d1zdkC489TxrQOs8D/WILx0Pocs2ELwa9TnrKtqnbyGsS', 'admin', NULL, 'activo', '2026-11-18 19:54:35'),
(3, 'Martha Cuervo', NULL, NULL, NULL, NULL, 'patriciacc2064@gmail.com', '$2y$12$TK9.fDF8Malt1eeZBZC8TeRJ08FBdTZ7EtzXzJ..82aeTNy42HCa6', 'cliente', NULL, 'activo', '2026-11-25 07:01:35'),
(4, 'Karen Bonilla', NULL, NULL, NULL, NULL, 'karen.bonilla@gmail.com', '$2y$12$HJkSOBFEUcqFPfJYn7doWOluenvzXeMc92wDsorZOQmyu3arTumXS', 'auxiliar', 'soportes/P0wDrNbIypk8xZNbXnAJs10Ds1WpLU2xZdGtBVUI.pdf', 'activo', '2026-11-25 08:28:17'),
(5, 'Mariana Avilez', NULL, NULL, NULL, NULL, 'marianaavilez@gmail.com', '$2y$12$k5W8ci9zZ2.97/gMI3awe.ZxjFShXaTsmEoUzxBNJ6PA/KSa9y1wW', 'veterinario', 'soportes/hnifjACIttyvrpa04NIKZMZtvK1wMFuf29rpkuTF.pdf', 'activo', '2026-11-25 10:09:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vacunaciones`
--

CREATE TABLE `vacunaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nombre_mascota` varchar(255) NOT NULL,
  `vacuna_aplicada` varchar(255) NOT NULL,
  `fecha_aplicacion` date NOT NULL,
  `proxima_vacuna` date DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `registrado_por` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_tienda`
--

CREATE TABLE `ventas_tienda` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo_factura` varchar(40) NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `metodo_pago` varchar(60) NOT NULL,
  `referencia_pago` varchar(80) DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `impuestos` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `items_detalle` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`items_detalle`)),
  `estado_entrega` varchar(60) NOT NULL DEFAULT 'Listo para recoger en tienda',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas_tienda`
--

INSERT INTO `ventas_tienda` (`id`, `codigo_factura`, `cliente_id`, `metodo_pago`, `referencia_pago`, `subtotal`, `impuestos`, `total`, `items_detalle`, `estado_entrega`, `created_at`, `updated_at`) VALUES
(1, 'FAC-20261130-CGAPC', 3, 'Transferencia Bancaria / Nequi / Daviplata', 'TRF-372293', 48739.50, 9260.50, 58000.00, '[{\"nombre\":\"Shampoo Hipoalerg\\u00e9nico Avena 500ml\",\"cantidad\":2,\"precio_unitario\":29000,\"subtotal\":58000}]', 'Listo para recoger en tienda', '2026-11-30 06:13:56', '2026-11-30 06:13:56');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_citas_cliente` (`cliente_id`),
  ADD KEY `fk_citas_mascota` (`mascota_id`),
  ADD KEY `fk_citas_veterinario` (`veterinario_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indices de la tabla `historias_clinicas`
--
ALTER TABLE `historias_clinicas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_historia_cita` (`cita_id`),
  ADD KEY `fk_historia_mascota` (`mascota_id`),
  ADD KEY `fk_historia_veterinario` (`veterinario_id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mascotas_cliente` (`cliente_id`);

--
-- Indices de la tabla `mascotas_clientes`
--
ALTER TABLE `mascotas_clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notificacion_usuario` (`usuario_id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `solicitudes_adopcion`
--
ALTER TABLE `solicitudes_adopcion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_solicitud_cliente` (`cliente_id`),
  ADD KEY `fk_solicitud_mascota` (`mascota_id`),
  ADD KEY `fk_solicitud_encargado` (`encargado_visita_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `vacunaciones`
--
ALTER TABLE `vacunaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ventas_tienda`
--
ALTER TABLE `ventas_tienda`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ventas_tienda_codigo_factura_unique` (`codigo_factura`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historias_clinicas`
--
ALTER TABLE `historias_clinicas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `mascotas_clientes`
--
ALTER TABLE `mascotas_clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `reportes`
--
ALTER TABLE `reportes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_adopcion`
--
ALTER TABLE `solicitudes_adopcion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `vacunaciones`
--
ALTER TABLE `vacunaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ventas_tienda`
--
ALTER TABLE `ventas_tienda`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `fk_citas_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_citas_mascota` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_citas_veterinario` FOREIGN KEY (`veterinario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `historias_clinicas`
--
ALTER TABLE `historias_clinicas`
  ADD CONSTRAINT `fk_historia_cita` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_historia_mascota` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_historia_veterinario` FOREIGN KEY (`veterinario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD CONSTRAINT `fk_mascotas_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `fk_notificacion_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `solicitudes_adopcion`
--
ALTER TABLE `solicitudes_adopcion`
  ADD CONSTRAINT `fk_solicitud_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_solicitud_encargado` FOREIGN KEY (`encargado_visita_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_solicitud_mascota` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
