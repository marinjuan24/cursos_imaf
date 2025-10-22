-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-10-2025 a las 21:37:49
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `cursos_imaf`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `estado`) VALUES
(2, 'Estetica', 'activo'),
(3, 'Reposteria', 'activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `certificados`
--

CREATE TABLE `certificados` (
  `id` int(11) NOT NULL,
  `inscripcion_id` int(11) NOT NULL,
  `plantilla_id` int(11) DEFAULT NULL,
  `codigo_certificado` varchar(50) NOT NULL,
  `fecha_emision` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_descarga` timestamp NULL DEFAULT NULL,
  `descargado` tinyint(1) DEFAULT 0,
  `archivo_certificado` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `curso_base`
--

CREATE TABLE `curso_base` (
  `id` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `categoria_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `curso_base`
--

INSERT INTO `curso_base` (`id`, `nombre`, `descripcion`, `estado`, `fecha_creacion`, `categoria_id`) VALUES
(1, 'Barberia', NULL, 'activo', '2025-09-15 05:21:11', 2),
(3, 'Tortas', NULL, 'activo', '2025-09-22 20:50:02', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `curso_promocion`
--

CREATE TABLE `curso_promocion` (
  `id` int(11) NOT NULL,
  `curso_base_id` int(11) NOT NULL,
  `profesor_id` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `dias_clase` varchar(100) NOT NULL,
  `hora_clase` time NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cupo_maximo` int(11) DEFAULT 20,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion_adicional` text DEFAULT NULL,
  `estado` enum('disponible','en_curso','terminado','cancelado') DEFAULT 'disponible',
  `finalizado_por` int(11) DEFAULT NULL,
  `fecha_finalizacion` timestamp NULL DEFAULT NULL,
  `motivo_cierre` text DEFAULT NULL,
  `duracion_horas` int(11) DEFAULT NULL,
  `cupo_minimo` int(11) DEFAULT 0,
  `foto_url` varchar(255) DEFAULT NULL,
  `nivel_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` enum('administrador','docente') NOT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `experiencia` text DEFAULT NULL,
  `fecha_contratacion` date DEFAULT NULL,
  `salario` decimal(10,2) DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id`, `usuario_id`, `tipo`, `categoria_id`, `experiencia`, `fecha_contratacion`, `salario`, `estado`) VALUES
(1, 1, 'administrador', NULL, 'Administrador del sistema', '2020-01-01', 0.00, 'activo'),
(16, 13, 'docente', 2, NULL, NULL, NULL, 'activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
--

CREATE TABLE `estudiantes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha_inscripcion` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estudiantes`
--

INSERT INTO `estudiantes` (`id`, `usuario_id`, `fecha_inscripcion`, `estado`) VALUES
(20, 12, '2025-09-30 18:35:47', 'activo'),
(21, 14, '2025-10-05 21:18:19', 'activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id` int(11) NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `curso_promocion_id` int(11) NOT NULL,
  `fecha_inscripcion` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','aprobado','rechazado','en_curso','completado','reprobado') DEFAULT 'pendiente',
  `estado_pago` enum('pendiente','aceptado','rechazado') DEFAULT 'pendiente',
  `verificado_por` int(11) DEFAULT NULL,
  `fecha_verificacion` timestamp NULL DEFAULT NULL,
  `comprobante_pago` varchar(255) DEFAULT NULL,
  `numero_referencia` varchar(100) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `motivo_rechazo` varchar(255) DEFAULT NULL,
  `calificacion_final` decimal(5,2) DEFAULT NULL,
  `fecha_calificacion` timestamp NULL DEFAULT NULL,
  `calificado_por` int(11) DEFAULT NULL,
  `participante` enum('no','si') DEFAULT 'no'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `municipios`
--

CREATE TABLE `municipios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `municipios`
--

INSERT INTO `municipios` (`id`, `nombre`, `estado`) VALUES
(1, 'San Felipe', 'activo'),
(2, 'Independencia', 'activo'),
(3, 'Bruzual', 'activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `niveles`
--

CREATE TABLE `niveles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `niveles`
--

INSERT INTO `niveles` (`id`, `nombre`, `estado`) VALUES
(1, 'Avanzado', 'activo'),
(2, 'Basico', 'activo'),
(3, 'Intermedio', 'activo'),
(4, 'Profesional', 'activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `inscripcion_id` int(11) DEFAULT NULL,
  `curso_promocion_id` int(11) DEFAULT NULL,
  `titulo` varchar(200) NOT NULL,
  `mensaje` text NOT NULL,
  `tipo` enum('info','success','warning','error') DEFAULT 'info',
  `leida` tinyint(1) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_lectura` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `notificaciones`
--

INSERT INTO `notificaciones` (`id`, `usuario_id`, `inscripcion_id`, `curso_promocion_id`, `titulo`, `mensaje`, `tipo`, `leida`, `fecha_creacion`, `fecha_lectura`) VALUES
(5, 12, NULL, NULL, '¡Bienvenido!', 'Tu cuenta ha sido creada exitosamente. Ya puedes inscribirte en los cursos disponibles.', 'success', 1, '2025-09-30 18:31:48', '2025-09-30 18:32:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `inscripcion_id` int(11) NOT NULL,
  `curso_promocion_id` int(11) DEFAULT NULL,
  `monto` decimal(10,2) NOT NULL,
  `referencia` varchar(100) NOT NULL,
  `banco` varchar(100) DEFAULT NULL,
  `metodo` enum('transferencia','pago_movil','efectivo','tarjeta','otro') DEFAULT 'pago_movil',
  `fecha_pago` date DEFAULT NULL,
  `imagen_comprobante` varchar(255) DEFAULT NULL,
  `estado` enum('pendiente','aceptado','rechazado') DEFAULT 'pendiente',
  `verificado_por` int(11) DEFAULT NULL,
  `fecha_verificacion` timestamp NULL DEFAULT NULL,
  `observacion` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `pagos`
--
DELIMITER $$
CREATE TRIGGER `trg_pagos_bi_sync_curso` BEFORE INSERT ON `pagos` FOR EACH ROW BEGIN
  DECLARE v_curso INT;
  SELECT i.curso_promocion_id INTO v_curso
  FROM inscripciones i
  WHERE i.id = NEW.inscripcion_id;
  SET NEW.curso_promocion_id = v_curso;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_pagos_bu_sync_curso` BEFORE UPDATE ON `pagos` FOR EACH ROW BEGIN
  DECLARE v_curso INT;
  -- Si cambia la inscripcion, resincroniza el curso
  IF NEW.inscripcion_id <> OLD.inscripcion_id OR NEW.curso_promocion_id IS NULL THEN
    SELECT i.curso_promocion_id INTO v_curso
    FROM inscripciones i
    WHERE i.id = NEW.inscripcion_id;
    SET NEW.curso_promocion_id = v_curso;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plantillas_certificado`
--

CREATE TABLE `plantillas_certificado` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `archivo_fondo` varchar(255) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones_usuario`
--

CREATE TABLE `sesiones_usuario` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `rol_activo` enum('administrador','docente','estudiante') NOT NULL,
  `fecha_inicio` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_fin` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `activa` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sesiones_usuario`
--

INSERT INTO `sesiones_usuario` (`id`, `usuario_id`, `rol_activo`, `fecha_inicio`, `fecha_fin`, `ip_address`, `user_agent`, `activa`) VALUES
(1, 1, 'administrador', '2025-09-15 04:19:57', '2025-09-15 04:25:31', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(2, 1, 'administrador', '2025-09-15 04:25:32', '2025-09-15 04:29:18', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(3, 1, 'administrador', '2025-09-15 04:29:44', '2025-09-15 04:52:45', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(4, 1, 'administrador', '2025-09-15 04:52:45', '2025-09-15 05:02:02', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(5, 1, 'administrador', '2025-09-15 05:02:02', '2025-09-15 05:17:35', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(6, 1, 'administrador', '2025-09-15 05:17:35', '2025-09-15 05:25:41', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(7, 1, 'administrador', '2025-09-15 05:25:41', '2025-09-15 05:29:17', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(10, 1, 'administrador', '2025-09-15 05:30:14', '2025-09-15 05:41:06', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(11, 1, 'administrador', '2025-09-15 05:41:13', '2025-09-15 05:41:37', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(13, 1, 'administrador', '2025-09-15 05:42:19', '2025-09-15 06:01:46', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(14, 1, 'administrador', '2025-09-15 06:01:46', '2025-09-15 06:27:13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(16, 1, 'administrador', '2025-09-15 06:27:24', '2025-09-15 06:34:28', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(17, 1, 'administrador', '2025-09-15 06:34:28', '2025-09-15 06:40:53', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(18, 1, 'administrador', '2025-09-15 06:40:53', '2025-09-15 06:44:38', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(19, 1, 'administrador', '2025-09-15 06:44:38', '2025-09-15 06:46:01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(20, 1, 'administrador', '2025-09-15 06:46:01', '2025-09-15 07:09:41', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(22, 1, 'administrador', '2025-09-15 07:10:00', '2025-09-15 08:06:47', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(24, 1, 'administrador', '2025-09-15 08:07:18', '2025-09-15 08:15:04', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(25, 1, 'administrador', '2025-09-15 08:15:04', '2025-09-15 08:18:48', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(26, 1, 'administrador', '2025-09-15 08:18:48', '2025-09-15 08:21:20', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(27, 1, 'administrador', '2025-09-15 08:21:20', '2025-09-15 08:41:35', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(28, 1, 'administrador', '2025-09-15 08:41:35', '2025-09-15 09:09:17', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(29, 1, 'administrador', '2025-09-15 09:09:17', '2025-09-15 09:21:27', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(30, 1, 'administrador', '2025-09-15 09:21:27', '2025-09-18 03:10:35', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(31, 1, 'administrador', '2025-09-18 03:10:35', '2025-09-18 03:13:07', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(33, 1, 'administrador', '2025-09-18 03:13:22', '2025-09-22 14:26:40', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(35, 1, 'administrador', '2025-09-22 14:26:40', '2025-09-22 14:31:25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(36, 1, 'administrador', '2025-09-22 14:31:32', '2025-09-22 14:32:56', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(37, 1, 'administrador', '2025-09-22 14:33:04', '2025-09-22 14:39:14', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(38, 1, 'administrador', '2025-09-22 14:39:22', '2025-09-22 15:43:03', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(40, 1, 'administrador', '2025-09-22 15:46:27', '2025-09-22 15:52:34', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(41, 1, 'administrador', '2025-09-22 17:20:40', '2025-09-22 20:15:06', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(42, 1, 'administrador', '2025-09-22 20:15:07', '2025-09-22 20:38:40', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(44, 1, 'administrador', '2025-09-22 20:38:55', '2025-09-22 20:41:04', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(46, 1, 'administrador', '2025-09-22 20:41:18', '2025-09-30 18:24:12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(47, 1, 'administrador', '2025-09-30 18:24:12', '2025-09-30 18:28:06', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(48, 12, 'estudiante', '2025-09-30 18:32:02', '2025-09-30 18:32:11', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(49, 1, 'administrador', '2025-09-30 18:32:13', '2025-09-30 21:12:30', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(50, 1, 'administrador', '2025-09-30 21:12:30', '2025-10-02 12:23:10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0),
(51, 1, 'administrador', '2025-10-02 12:23:10', '2025-10-02 13:04:02', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 0),
(52, 1, 'administrador', '2025-10-05 21:14:18', '2025-10-05 21:14:26', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 0),
(53, 1, 'administrador', '2025-10-05 21:15:06', '2025-10-07 17:19:24', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 0),
(54, 1, 'administrador', '2025-10-07 17:19:25', '2025-10-07 17:20:00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 0),
(55, 13, 'docente', '2025-10-07 17:20:11', '2025-10-07 17:42:07', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 0),
(56, 1, 'administrador', '2025-10-07 17:42:09', '2025-10-07 17:43:36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 0),
(57, 14, 'estudiante', '2025-10-07 17:43:45', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `municipio_id` int(11) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto_perfil` varchar(255) DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `cedula`, `nombre`, `apellido`, `contraseña`, `correo`, `telefono`, `direccion`, `municipio_id`, `fecha_nacimiento`, `fecha_registro`, `foto_perfil`, `estado`) VALUES
(1, 'admin', 'Administrador', 'Sistema', '$2y$10$/B/dmjSkcwmG21fsOVbijO2AV1w2uvtepWUBkmNf6QLLCboJObSe6', 'admin@imaf.com', '0000000000', 'Sistema', 1, '1990-01-01', '2025-09-15 04:19:35', NULL, 'activo'),
(12, '29639709', 'Jencer', 'Ojeda', '$2y$10$rKqxJ8I.f9KIvIJ1J0y0FOyHNNKNt3UzXVW35cr41yoi5gykkRS0O', 'jencer@gmail.com', '04120552295', 'San miguel Calle 4', 2, '2002-12-20', '2025-09-30 18:31:48', NULL, 'activo'),
(13, '7514128', 'Ivan', 'Marin', '$2y$10$7Ry3U7Bf3BvbOyO/6aEbLeqHhdCizs8H/ugm7FN8uJVW2/MhKA4Vm', 'ivan@gmail.com', '04120514619', 'Alto de yurubi', 2, '1960-06-22', '2025-09-30 18:34:19', NULL, 'activo'),
(14, '29588843', 'Juan', 'Marin', '$2y$10$erDiOknhbhdczU011Pkja.695m6d6/oaTWYz1770m3MZDbeavIHCK', 'imjuan940@gmail.com', '04120469015', 'Alto de yurubi', 2, '2002-10-24', '2025-10-05 21:18:19', NULL, 'activo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `certificados`
--
ALTER TABLE `certificados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_certificado` (`codigo_certificado`),
  ADD KEY `inscripcion_id` (`inscripcion_id`),
  ADD KEY `idx_certificados_plantilla` (`plantilla_id`);

--
-- Indices de la tabla `curso_base`
--
ALTER TABLE `curso_base`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_curso_base_categoria_id` (`categoria_id`);

--
-- Indices de la tabla `curso_promocion`
--
ALTER TABLE `curso_promocion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `curso_base_id` (`curso_base_id`),
  ADD KEY `profesor_id` (`profesor_id`),
  ADD KEY `idx_curso_promocion_estado` (`estado`),
  ADD KEY `idx_curso_promocion_fecha` (`fecha_inicio`,`fecha_fin`),
  ADD KEY `idx_curso_finalizado_por` (`finalizado_por`),
  ADD KEY `idx_curso_promocion_nivel` (`nivel_id`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_empleados_tipo` (`tipo`),
  ADD KEY `idx_empleados_categoria` (`categoria_id`);

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_inscripcion` (`estudiante_id`,`curso_promocion_id`),
  ADD KEY `curso_promocion_id` (`curso_promocion_id`),
  ADD KEY `idx_inscripciones_estado` (`estado`),
  ADD KEY `idx_inscripciones_verificado_por` (`verificado_por`),
  ADD KEY `idx_inscripciones_calificado_por` (`calificado_por`);

--
-- Indices de la tabla `municipios`
--
ALTER TABLE `municipios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `niveles`
--
ALTER TABLE `niveles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_notificaciones_leida` (`leida`),
  ADD KEY `idx_notif_inscripcion` (`inscripcion_id`),
  ADD KEY `idx_notif_curso` (`curso_promocion_id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_referencia` (`referencia`),
  ADD KEY `idx_pagos_inscripcion` (`inscripcion_id`),
  ADD KEY `idx_pagos_estado` (`estado`),
  ADD KEY `idx_pagos_verificado_por` (`verificado_por`),
  ADD KEY `idx_pagos_curso` (`curso_promocion_id`);

--
-- Indices de la tabla `plantillas_certificado`
--
ALTER TABLE `plantillas_certificado`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `sesiones_usuario`
--
ALTER TABLE `sesiones_usuario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_sesiones_activa` (`activa`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `idx_usuarios_cedula` (`cedula`),
  ADD KEY `idx_usuarios_correo` (`correo`),
  ADD KEY `idx_usuarios_municipio_id` (`municipio_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `certificados`
--
ALTER TABLE `certificados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `curso_base`
--
ALTER TABLE `curso_base`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `curso_promocion`
--
ALTER TABLE `curso_promocion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `municipios`
--
ALTER TABLE `municipios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `niveles`
--
ALTER TABLE `niveles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `plantillas_certificado`
--
ALTER TABLE `plantillas_certificado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sesiones_usuario`
--
ALTER TABLE `sesiones_usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `certificados`
--
ALTER TABLE `certificados`
  ADD CONSTRAINT `fk_certificados_inscripcion` FOREIGN KEY (`inscripcion_id`) REFERENCES `inscripciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_certificados_plantilla` FOREIGN KEY (`plantilla_id`) REFERENCES `plantillas_certificado` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `curso_base`
--
ALTER TABLE `curso_base`
  ADD CONSTRAINT `fk_curso_base_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);

--
-- Filtros para la tabla `curso_promocion`
--
ALTER TABLE `curso_promocion`
  ADD CONSTRAINT `curso_promocion_ibfk_1` FOREIGN KEY (`curso_base_id`) REFERENCES `curso_base` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `curso_promocion_ibfk_2` FOREIGN KEY (`profesor_id`) REFERENCES `empleados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_curso_finalizado_por` FOREIGN KEY (`finalizado_por`) REFERENCES `empleados` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_curso_promocion_nivel` FOREIGN KEY (`nivel_id`) REFERENCES `niveles` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `empleados_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_empleados_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD CONSTRAINT `estudiantes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD CONSTRAINT `fk_inscripciones_calificado_por` FOREIGN KEY (`calificado_por`) REFERENCES `empleados` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_inscripciones_verificado_por` FOREIGN KEY (`verificado_por`) REFERENCES `empleados` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inscripciones_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscripciones_ibfk_2` FOREIGN KEY (`curso_promocion_id`) REFERENCES `curso_promocion` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `fk_notif_curso` FOREIGN KEY (`curso_promocion_id`) REFERENCES `curso_promocion` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_notif_inscripcion` FOREIGN KEY (`inscripcion_id`) REFERENCES `inscripciones` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notificaciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `fk_pagos_curso` FOREIGN KEY (`curso_promocion_id`) REFERENCES `curso_promocion` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pagos_inscripcion` FOREIGN KEY (`inscripcion_id`) REFERENCES `inscripciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pagos_verificado_por` FOREIGN KEY (`verificado_por`) REFERENCES `empleados` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `sesiones_usuario`
--
ALTER TABLE `sesiones_usuario`
  ADD CONSTRAINT `sesiones_usuario_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_municipio` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
