-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-11-2025 a las 16:26:30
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
-- Base de datos: `repositorio`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asesores`
--

CREATE TABLE `asesores` (
  `id_asesor` int(11) NOT NULL,
  `nombre_completo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asesores`
--

INSERT INTO `asesores` (`id_asesor`, `nombre_completo`) VALUES
(3, 'Asesor No Especificado'),
(7, 'Dr. Sergio'),
(6, 'DR. SERGIO PÉREZ LANDERO'),
(4, 'ING. EDISON MILTON BALVÍN SÁNCHEZ'),
(2, 'ING. JAVIER REYES ORTEGA'),
(1, 'MTRO. EDISON MILTON BALVÍN SÁNCHEZ'),
(5, 'SERGIO PEREZ LANDEROS');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autores`
--

CREATE TABLE `autores` (
  `id_autor` int(11) NOT NULL,
  `nombre_completo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `autores`
--

INSERT INTO `autores` (`id_autor`, `nombre_completo`) VALUES
(5, 'Brandon Salvador Miramon'),
(4, 'Carolina Márquez Santiago'),
(1, 'EVANGELINA PASCUAL TERESA'),
(10, 'LUIS ANTONIO OCHOA REYES'),
(3, 'Luis Fernando González Torres'),
(7, 'MARCELINO GONZALEZ REYES'),
(9, 'Rosa María Arista Candía'),
(8, 'SANDRA CARMONA JUAN'),
(6, 'true'),
(2, 'Victor Manuel Cruz Calleja');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(45) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `descripcion`) VALUES
(1, 'ingenieria', 'Tesis sobre diseño, desarrollo y aplicación técnica.'),
(2, 'ciencias sociales ', 'Estudios sobre sociedad, cultura y comportamiento.'),
(3, 'Tecnología de la Información', 'Investigación en software, redes y sistemas TI.'),
(4, 'Pedagogia', 'Análisis de métodos, prácticas y teorías educativas.'),
(5, 'Medio ambiente', 'Proyectos sobre sostenibilidad y recursos naturales.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios_tesis`
--

CREATE TABLE `comentarios_tesis` (
  `id` int(11) NOT NULL,
  `id_tesis` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `comentario` text NOT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comentarios_tesis`
--

INSERT INTO `comentarios_tesis` (`id`, `id_tesis`, `id_usuario`, `comentario`, `fecha`) VALUES
(1, 8, 7, 'Comentario ultra simple de prueba', '2025-11-05 11:58:17'),
(2, 8, 7, 'Sistema ultra simple funcionando', '2025-11-05 12:00:12'),
(3, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:12'),
(4, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:13'),
(5, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:13'),
(6, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:14'),
(7, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:14'),
(8, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:14'),
(9, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:14'),
(10, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:15'),
(11, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:15'),
(12, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:20'),
(13, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:22'),
(14, 31, 1001, 'MUY BUEN TRABAJOO', '2025-11-05 12:02:34'),
(15, 31, 1001, 'm veklenalkpowvmw', '2025-11-06 09:00:31'),
(16, 31, 1001, 'm veklenalkpowvmw', '2025-11-06 09:00:33'),
(17, 31, 1001, 'm veklenalkpowvmw', '2025-11-06 09:00:34'),
(18, 31, 1001, 'm veklenalkpowvmw', '2025-11-06 09:00:34'),
(19, 8, 1, 'Test comentario directo 16:06:40', '2025-11-06 09:06:40'),
(20, 31, 1001, 'muy buen trabajo', '2025-11-06 09:09:10'),
(21, 31, 1001, 'muy buen trabajo', '2025-11-06 09:09:12'),
(22, 31, 1001, 'muy buen trabajo', '2025-11-06 09:09:12'),
(23, 31, 1001, 'muy buen trabajo', '2025-11-06 09:09:12'),
(24, 31, 1001, 'muy buen trabajo', '2025-11-06 09:09:13'),
(25, 31, 1001, 'muy buen trabajo', '2025-11-06 09:09:13'),
(26, 31, 1001, 'muy buen trabajo', '2025-11-06 09:09:13'),
(27, 31, 1001, 'muy buen trabajo', '2025-11-06 09:09:13'),
(28, 8, 1, 'Test diagnóstico 16:21:08', '2025-11-06 09:21:08'),
(29, 26, 1001, 'muy bien', '2025-11-06 09:22:17'),
(30, 26, 1001, 'muy bien', '2025-11-06 09:22:20'),
(31, 26, 1001, 'muy bien', '2025-11-06 09:22:20'),
(32, 26, 1001, 'muy bien', '2025-11-06 09:22:20'),
(33, 26, 1001, 'muy bien', '2025-11-06 09:22:20'),
(34, 26, 1001, 'muy bien', '2025-11-06 09:22:20'),
(35, 26, 1001, 'muy bien', '2025-11-06 09:22:21'),
(36, 26, 1001, 'muy bien', '2025-11-06 09:22:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion_pie`
--

CREATE TABLE `configuracion_pie` (
  `id` int(11) NOT NULL,
  `titulo_institucional` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `email_soporte` varchar(100) DEFAULT NULL,
  `horario_soporte` varchar(100) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `mostrar_redes` tinyint(1) DEFAULT 1,
  `mostrar_soporte` tinyint(1) DEFAULT 1,
  `texto_copyright` varchar(255) DEFAULT NULL,
  `version_sistema` varchar(50) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion_pie`
--

INSERT INTO `configuracion_pie` (`id`, `titulo_institucional`, `descripcion`, `direccion`, `telefono`, `email_soporte`, `horario_soporte`, `facebook_url`, `twitter_url`, `instagram_url`, `linkedin_url`, `mostrar_redes`, `mostrar_soporte`, `texto_copyright`, `version_sistema`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(1, 'Repositorio Institucional', 'Plataforma dedicada a la gestión, preservación y difusión de tesis universitarias. Facilitamos el acceso abierto al conocimiento académico, impulsando la investigación y la transparencia.', 'Sede Central: [Dirección / Campus Principal]', '+7971406077', 'soporte@repositorio.edu', 'Lunes a Viernes, 8:00 - 17:00', '#', '#', '#', '#', 1, 1, 'Repositorio Institucional de Tesis. Todos los derechos reservados.', 'V1.5.0 - Institutional Repositorium', '2025-11-04 06:09:57', '2025-11-04 06:09:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `email_verifications`
--

CREATE TABLE `email_verifications` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `pass_hash` varchar(255) NOT NULL,
  `code_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `email_verifications`
--

INSERT INTO `email_verifications` (`id`, `email`, `nombre`, `pass_hash`, `code_hash`, `expires_at`, `verified_at`, `created_at`, `ip`, `user_agent`) VALUES
(2, 'brayan36alexander@gmail.com', 'alan', '$2y$10$3iUqvMS7/11xTWx0ayjqyeUeZecslJz6ZX3b72IoDOeFyOW/ZAS3K', '4652431ea5ca550632627164d3c972a4418125e6683f986214f400f7e9dc1226', '2025-09-24 18:05:52', NULL, '2025-09-24 09:55:52', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36 OPR/121.0.0.0'),
(19, 'rodriherrera423@gmail.com', 'rodrigo herrera herrera', '$2y$10$CcLNEIReRvgzaF8MKLpD.eZTBqEIuUK2qzPn9nIQO2byN1OyZcZze', 'ef2ab2c7fee225948a026be7696d12cecc0824828ec6d9a2d875a2bfd9412d3f', '2025-09-29 01:40:01', NULL, '2025-09-28 17:30:01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(22, 'jocados452@gmail.com', 'josue Cabrera Dominguez', '$2y$10$FWwXHKumh6/fxNrtgsPDEOJvY/GtNV31GIWay2Ur/AhOJS6.MQ45y', '1d266d19691e8127594650cff262b011eccdbf2ac8ac57626ee70db045b20784', '2025-09-30 21:24:22', NULL, '2025-09-30 13:14:22', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(30, 'brayan256alexander@gmail.com', 'kyo', '$2y$10$760frxr1h0iG2Nh0N1wINu1v3NgYjPvaYmp7O0pWMPjB.E9IThy86', 'd21f0cd53ea209be6b2d5c6348aeffb934a25e959d380312d49406a3b77b365a', '2025-10-12 01:37:57', NULL, '2025-10-11 17:27:57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0'),
(31, 'pameherrera0201@gmail.com', 'pamela herrera arroyo', '$2y$10$8GYtfD/RgQAbQ5Wit8.kfOM5jPPIrXUuRQemO4HxTMm4o505DDia.', 'f71b559643fc2958209ef9df13d3ff8c5b716dd014b10b97b50c862ae7af6c26', '2025-10-21 17:40:45', NULL, '2025-10-21 09:30:45', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(32, 'barrientosbonillajosecarlos@gmail.com', 'jose carlos', '$2y$10$a2MFpP9bsjNW0jCcSDyqA.0MkF.li3m1z7bCS7Y9GI97m9nO6dlES', '0de89f03cdce875c1583250e152c037dcaace39a02d577bf8107f53c7c0802c1', '2025-10-27 20:26:14', NULL, '2025-10-27 13:16:14', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_tesis`
--

CREATE TABLE `estado_tesis` (
  `id_estado` int(11) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_tesis`
--

INSERT INTO `estado_tesis` (`id_estado`, `descripcion`) VALUES
(1, 'Aprobada'),
(2, 'Pendiente'),
(3, 'Rechazada'),
(4, 'En Revisión');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favoritos_usuario`
--

CREATE TABLE `favoritos_usuario` (
  `id` int(11) NOT NULL,
  `id_tesis` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `favoritos_usuario`
--

INSERT INTO `favoritos_usuario` (`id`, `id_tesis`, `id_usuario`, `fecha`) VALUES
(5, 31, 1001, '2025-11-06 09:09:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metadatos_tesis`
--

CREATE TABLE `metadatos_tesis` (
  `id` int(11) NOT NULL,
  `id_tesis` int(11) NOT NULL,
  `paginas_totales` int(11) DEFAULT NULL,
  `tamano_archivo` int(11) DEFAULT NULL COMMENT 'Tamaño en bytes',
  `fecha_creacion_pdf` datetime DEFAULT NULL,
  `software_creacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `metadatos_tesis`
--

INSERT INTO `metadatos_tesis` (`id`, `id_tesis`, `paginas_totales`, `tamano_archivo`, `fecha_creacion_pdf`, `software_creacion`) VALUES
(4, 8, 154, 5599322, NULL, 'Microsoft® Word 2016'),
(5, 9, 134, 3925519, NULL, 'Microsoft® Word 2016'),
(11, 15, 119, 1429625, NULL, 'Microsoft® Word para Microsoft 365'),
(12, 16, 119, 1429625, NULL, 'Microsoft® Word para Microsoft 365'),
(14, 18, 145, 3769564, NULL, 'Microsoft® Word 2016'),
(15, 19, 154, 5599322, NULL, 'Microsoft® Word 2016'),
(16, 20, 134, 3925519, NULL, 'Microsoft® Word 2016'),
(17, 21, 118, 3569904, NULL, 'Microsoft® Word 2016'),
(18, 22, 51, 4531193, NULL, 'Microsoft® Word 2016'),
(19, 23, 145, 3769564, NULL, 'Microsoft® Word 2016'),
(20, 24, 119, 1429625, NULL, 'Microsoft® Word para Microsoft 365'),
(21, 25, 40, 1922346, NULL, 'Microsoft® Word 2016'),
(22, 26, 51, 4531193, NULL, 'Microsoft® Word 2016'),
(23, 27, 137, 6415707, NULL, 'Microsoft® Word 2016'),
(24, 28, 95, 3779358, NULL, 'Microsoft® Word 2016'),
(25, 29, 119, 1429625, NULL, 'Microsoft® Word para Microsoft 365'),
(26, 30, 51, 4531193, NULL, 'Microsoft® Word 2016'),
(27, 31, 119, 1429625, NULL, 'Microsoft® Word para Microsoft 365'),
(28, 32, 154, 5599322, NULL, 'Microsoft® Word 2016');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `opciones`
--

CREATE TABLE `opciones` (
  `id_opciones` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `descripcion` varchar(300) NOT NULL,
  `ruta` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `opciones`
--

INSERT INTO `opciones` (`id_opciones`, `id_rol`, `descripcion`, `ruta`) VALUES
(1, 3, 'Ver Tesis', '../vista/verTesis.php'),
(2, 3, 'Buscar Tesis', '../vista/BuscarTesis.php'),
(3, 3, 'Mis Favoritos', '../vista/MisFavoritos.php'),
(4, 3, 'Descargas ', '../vista/DescargasTesis.php'),
(5, 3, 'Mi Perfil', '../vista/MiPerfil.php'),
(6, 2, 'Subir Tesis', '../vista/SubirTesis.php'),
(7, 2, 'Mi Perfil', '../vista/MiPerfil.php'),
(8, 2, 'Mis Proyectos', '../vista/MisProyectos.php'),
(9, 2, 'ver Tesis.php', '../vista/verTesis.php'),
(10, 1, 'Gestionar Usuarios', '../vista/GestionarUsuarios.php'),
(11, 1, 'Gestionar Tesis', '../vista/GestionarTesis.php'),
(12, 1, 'Mi Perfil', '../vista/MiPerfil.php'),
(13, 1, 'solicitudes', '../vista/solicitudes.php'),
(14, 1, 'subir tesis ', '../vista/SubirTesis.php'),
(100, 1, 'ver Tesis.php', '../vista/verTesis.php');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `email`, `token_hash`, `expires_at`, `used_at`, `created_at`, `ip`, `user_agent`) VALUES
(25, 7, 'brayan36alexander@gmail.com', '437c6ab480c9ba3b3883d4766e37d2ed4c84e940da2d0908a16e122c481badfd', '2025-10-07 20:57:27', '2025-10-07 12:52:52', '2025-10-07 12:52:27', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36 OPR/121.0.0.0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `rol` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `rol`) VALUES
(1, 'administrador'),
(2, 'profesor'),
(3, 'estudiante');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles_autor`
--

CREATE TABLE `roles_autor` (
  `id_rol_autor` int(11) NOT NULL,
  `rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles_autor`
--

INSERT INTO `roles_autor` (`id_rol_autor`, `rol`) VALUES
(1, 'Autor Directo'),
(2, 'Coautor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tesis`
--

CREATE TABLE `tesis` (
  `id_tesis` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `resumen` text NOT NULL,
  `ruta_archivo_pdf` varchar(500) NOT NULL,
  `fecha_publicacion` date NOT NULL,
  `palabras_clave` text DEFAULT NULL,
  `id_autor` int(11) NOT NULL,
  `id_rol_autor` int(11) NOT NULL,
  `id_asesor_interno` int(11) NOT NULL,
  `id_asesor_externo` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `id_usuario_sube` int(11) NOT NULL,
  `id_estado` int(11) NOT NULL DEFAULT 2,
  `comentario_rechazo` text DEFAULT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tesis`
--

INSERT INTO `tesis` (`id_tesis`, `titulo`, `resumen`, `ruta_archivo_pdf`, `fecha_publicacion`, `palabras_clave`, `id_autor`, `id_rol_autor`, `id_asesor_interno`, `id_asesor_externo`, `id_categoria`, `id_usuario_sube`, `id_estado`, `comentario_rechazo`, `fecha_subida`) VALUES
(8, 'Diseño e implementación de portal web institucional', 'Este reporte detalla el proceso de diseño e implementación de un portal web institucional, abordando aspectos técnicos y teóricos necesarios para su desarrollo. Se exploran herramientas y metodologías que facilitan la creación de un sitio web funcional y accesible, alineado con las necesidades de la comunidad educativa.', 'tesis_70620c75e6.pdf', '2021-05-01', 'portal web, tecnología informática, usabilidad, interfaz gráfica, PHP, CSS, JavaScript, seguridad informática', 4, 1, 1, 2, 3, 7, 1, NULL, '2025-10-20 15:42:38'),
(9, 'Implementación del Front End para Sistema de Evaluación Docente – SEDOC de la UIEPA', 'El proyecto Sistema de Evaluación Docente (SEDOC) busca optimizar la evaluación docente en la UIEPA, facilitando el acceso a información actualizada sobre alumnos, profesores y materias. Desarrollado como un software híbrido, permite un control eficiente de datos y genera reportes confiables y oportunos, mejorando así la calidad educativa y agilizando procesos que antes tomaban semanas.', 'tesis_21db5e3e21.pdf', '2023-01-01', 'SEDOC, evaluación docente, software híbrido, calidad educativa, información actualizada, control de datos, reportes, optimización', 5, 1, 1, 2, 3, 7, 1, NULL, '2025-10-20 15:57:24'),
(15, 'Implementación del Front-End para la Red Autónoma de Agroecología Tlachtikpak Chu Chut', 'Este trabajo presenta la implementación del front-end para una red autónoma de agroecología, abordando aspectos técnicos y teóricos relacionados con el desarrollo web. Se busca contribuir al desarrollo autosustentable mediante el uso de tecnologías informáticas.', 'tesis_39d04109bb.pdf', '2021-07-01', 'Front-End, Agroecología, Desarrollo Web, Tecnologías Informáticas, Sustentabilidad, Interfaz Gráfica, PHP, Usabilidad', 9, 1, 1, 6, 3, 1001, 1, NULL, '2025-10-22 23:07:23'),
(16, 'Implementación del Front-End para la Red Autónoma de Agroecología Tlahtikpak Chu Chut', 'Este trabajo presenta la implementación del front-end para una red autónoma de agroecología, abordando aspectos técnicos y teóricos necesarios para su desarrollo. Se busca contribuir al desarrollo autosustentable mediante el uso de tecnologías informáticas.', 'tesis_1380aa6ec0.pdf', '2021-07-01', 'Front-End, Agroecología, Tecnología Informática, Desarrollo Autosustentable, Web, Interfaz Gráfica, PHP, JavaScript', 9, 1, 1, 6, 3, 1001, 1, NULL, '2025-10-23 16:16:45'),
(18, 'IMPLEMENTACIÓN DEL BACK END PARA EL SISTEMA DE EVALUACIÓN DOCENTE -SEDOC- DE LA UIEPA', 'El proyecto amplía el Sistema de Evaluación Docente -SEDOC- con nuevas funciones, permitiendo a los alumnos de la UIEPA evaluar a sus docentes. Facilita el proceso de evaluación, que antes era manual, y mejora la calidad educativa al ofrecer reportes inmediatos y seguros sobre el desempeño docente.', 'tesis_850bae4e40.pdf', '2023-07-01', 'evaluación docente, SEDOC, sistema, educación, tecnología, software, informática, UIEPA', 1, 1, 1, 2, 3, 1001, 1, NULL, '2025-10-23 19:36:45'),
(19, 'DISEÑO E IMPLEMENTACIÓN DE PORTAL WEB INSTITUCIONAL', 'Al principio de la comunicación entre ordenadores era muy básica solo se\r\nintercambiaban mensajes o un acceso directo a los ficheros, como hoy lo hace FTP.\r\nLos informáticos se percataron que era necesario innovar un sistema de\r\ncomunicación que permitiese mostrar la información de forma intuitiva', 'tesis_66139f8412.pdf', '2021-05-01', 'portal web, tecnología informática, diseño web, usabilidad, base de datos, PHP, CSS, JavaScript', 4, 1, 1, 2, 3, 1001, 1, NULL, '2025-10-23 19:40:13'),
(20, 'IMPLEMENTACIÓN DEL FRONT END PARA SISTEMA DE EVALUACIÓN DOCENTE – SEDOC DE LA UIEPA', 'El proyecto Sistema de Evaluación Docente (SEDOC) busca agilizar la evaluación docente en la UIEPA, permitiendo un mejor control del desempeño académico. Desarrollado como un software híbrido, facilita la actualización de información de alumnos y profesores, y genera reportes confiables y oportunos para la toma de decisiones.', 'tesis_ada5871bea.pdf', '2023-01-01', 'evaluación docente, software híbrido, UIEPA, desempeño académico, calidad educativa, sistemático, reportes, control', 5, 1, 1, 2, 3, 1001, 1, NULL, '2025-10-23 19:52:12'),
(21, 'PROPUESTA METODOLÓGICA PARA EL MANTENIMIENTO DE SOFTWARE “MATRIZAGROECOL -ICA” IMPLEMENTADO EN LA UIEPA', 'Hoy en día el avance tecnológico ha sido una de las áreas que más cambios\r\nnos ha proporcionado y que gracias a estos avances la humanidad ha podido\r\nmejorar, simplificar y disminuir el tiempo en que estas se realizan. En los últimos\r\naños la Ingeniería de Software nos ha brindado soluciones a problemas complejos y\r\nque de cierta forma el ser humano no puede resolverlo de forma eficaz y con\r\nsoluciones congruentes.', 'tesis_636d12c8c1.pdf', '2023-06-01', 'mantenimiento de software, metodología ágil, programación, usabilidad, buenas prácticas, software, desarrollo, MATRIZAGROECOL-ICA', 2, 1, 1, 7, 3, 1001, 1, NULL, '2025-10-25 03:34:48'),
(22, 'ACTUALIZACIÓN A MANUAL DE ADMINISTRACIÓN DE RECURSOS EN UN CLUSTER LINUX CREADO DE MANERA VIRTUAL EN CENTOS 7', 'El presente trabajo se enfoca en la actualización de un manual de usuario para la administración de recursos en un clúster Linux, probado de manera virtual sobre Centos 7. Se busca mejorar la usabilidad y proporcionar instrucciones precisas para la configuración e implementación de elementos vitales, permitiendo a estudiantes y administradores optimizar el uso de recursos en supercomputación.', 'tesis_ac4b061437.pdf', '2020-12-01', 'Linux, clúster, manual, administración, recursos, Centos 7, supercomputación, virtualización', 3, 1, 1, 3, 3, 1001, 3, NULL, '2025-10-27 19:20:54'),
(23, 'IMPLEMENTACIÓN DEL BACK END PARA EL SISTEMA DE EVALUACIÓN DOCENTE -SEDOC- DE LA UIEPA', 'El proyecto amplía el Sistema de Evaluación Docente -SEDOC- añadiendo nuevas funciones. Este sistema permite a los alumnos de la UIEPA evaluar a sus docentes al final de cada cuatrimestre o semestre, facilitando la recolección de información sobre el desempeño docente y mejorando la calidad educativa. Se busca hacer más eficiente el proceso de evaluación, que anteriormente era manual y lento.', 'tesis_092047460c.pdf', '2023-07-01', 'evaluación docente, SEDOC, sistema, educación, tecnología, software, informática, UIEPA', 1, 1, 1, 2, 3, 1001, 4, NULL, '2025-10-28 16:59:59'),
(24, 'Implementación del Front-End para la Red Autónoma de Agroecología Tlahtikpak Chu Chut', 'Este trabajo presenta la implementación del front-end para una red autónoma de agroecología, destacando la importancia de las aplicaciones web en el desarrollo sostenible. Se abordan aspectos técnicos y teóricos relacionados con el diseño y desarrollo de interfaces, así como la interacción del usuario con el sistema.', 'tesis_8abdbc9077.pdf', '2021-07-01', 'Front-End, Agroecología, Desarrollo web, Interfaz, Tecnología, Sostenibilidad, PHP, Usabilidad', 9, 1, 1, 6, 3, 1001, 1, NULL, '2025-10-28 18:54:09'),
(25, 'Optimización de la Usabilidad del Front-End en la Implementación de la Página Web Institucional del EMSAD Santa Elena', 'Este trabajo se centra en la optimización de la usabilidad del front-end de la página web institucional del EMSAD Santa Elena, buscando mejorar la experiencia del usuario y la accesibilidad de la información. Se emplean metodologías de desarrollo iterativo y herramientas como Kanban para gestionar el proceso de implementación.', 'tesis_0d4bdbd6ba.pdf', '2024-06-01', 'usabilidad, front-end, página web, optimización, desarrollo, accesibilidad, metodología, Kanban', 7, 1, 1, 3, 1, 1001, 3, NULL, '2025-10-28 18:55:48'),
(26, 'Actualización a Manual de Administración de Recursos en un Cluster Linux Creado de Manera Virtual en CentOS 7', 'El trabajo se centra en la actualización de un manual de usuario para la administración de recursos en un clúster Linux, probado virtualmente en CentOS 7. Se busca mejorar la usabilidad y la precisión de las instrucciones, permitiendo que más usuarios comprendan y utilicen el manual. La investigación se realizó para optimizar procesos y facilitar la implementación de un sistema de monitoreo y gest', 'tesis_028b06883a.pdf', '2020-12-01', 'Cluster, Linux, CentOS 7, Administración, Recursos, Manual, Supercomputación, Virtualización', 3, 1, 1, 3, 3, 13, 1, NULL, '2025-10-28 19:22:45'),
(27, 'POSICIONAMIENTO DEL PORTAL WEB ETTEDDA EN LOS PRINCIPALES MOTORES DE BÚSQUEDA', 'No hay resumen.', 'tesis_3bd24d3122.pdf', '2022-11-01', 'posicionamiento, portal web, motores de búsqueda, SEO, marketing digital, análisis, propuesta, tecnología', 8, 1, 4, 5, 1, 1001, 4, NULL, '2025-10-29 19:49:39'),
(28, 'IMPLEMENTACIÓN DEL BACK-END PARA EL PORTAL WEB DE LA RED AUTÓNOMA EN AGROECOLOGÍA TLALTIKPAK CHUCHUT', 'Según el Diccionario panhispánico del Español Jurídico (2020) “Una página Web es\r\nun documento electrónico que puede contener cualquier tipo de contenido (texto,\r\nsonido, vídeo, programas, enlaces, imágenes, etc.), desarrollado mediante un\r\nLenguaje de Programación, generalmente el HTML, y que puede ser interpretado\r\npor un navegador”.\r\nEn la actualidad la necesidad de la comunicación entre los seres humanos ha sido\r\nuna tarea muy difícil de conseguir, mantener y lograr una mejora en la misma. La\r\ncomunicación se ha visto como una tarea valiosa la cual era una herramienta para\r\nel intercambio comercial, como empresas de ventas y servicios, así como la difusión\r\nde información para dar un mejor alcance.', 'tesis_31c5a9d4fe.pdf', '2022-08-01', 'agroecología, portal web, back-end, tecnología, desarrollo, sistema, metodología, programación', 10, 1, 1, 6, 3, 1001, 4, NULL, '2025-10-30 20:28:17'),
(29, 'Implementación del Front-End para la Red Autónoma de Agroecología Tlahtikpak Chu Chut', 'Este trabajo presenta la implementación del front-end para una red autónoma de agroecología, enfocándose en el desarrollo de aplicaciones web y la comunicación en la web. Se abordan aspectos técnicos y teóricos que sustentan el diseño y desarrollo de la interfaz gráfica, así como la integración de tecnologías como PHP, CSS y JavaScript.', 'tesis_8f7874b7c8.pdf', '2021-07-01', 'Front-End, Agroecología, Aplicaciones Web, Desarrollo, Interfaz Gráfica, Tecnologías, PHP, JavaScript', 9, 1, 1, 6, 3, 1001, 1, NULL, '2025-10-30 20:42:56'),
(30, 'Actualización a Manual de Administración de Recursos en un Cluster Linux Creado de Manera Virtual en Centos 7', 'El trabajo se centra en la actualización de un manual para la administración de recursos en un clúster Linux, probado virtualmente en Centos 7. Se busca mejorar la usabilidad y efectividad del manual, permitiendo a estudiantes y administradores optimizar procesos y evitar pérdidas de tiempo. Se implementarán pruebas virtuales y se actualizarán instrucciones para facilitar la comprensión y uso del', 'tesis_fa219e25a8.pdf', '2020-12-01', 'Cluster, Linux, Centos 7, Administración, Manual, Supercomputación, Virtualización, Optimización', 3, 2, 1, 3, 3, 13, 4, NULL, '2025-10-30 22:02:32'),
(31, 'Implementación del Front-End para la Red Autónoma de Agroecología Tlachtikpak Chu Chut', 'Este trabajo presenta la implementación del front-end para una red autónoma de agroecología, enfocándose en el desarrollo de aplicaciones web que faciliten la comunicación y el acceso a información relevante en el ámbito agroecológico. Se abordan aspectos técnicos y teóricos que sustentan el diseño y desarrollo del sistema propuesto.', 'tesis_d65f1c346f.pdf', '2021-07-01', 'Front-End, Agroecología, Desarrollo Web, Tecnología Informática, Aplicaciones Web, Comunicación, Sustentabilidad, Etnotecnologías', 9, 1, 1, 6, 3, 1001, 1, NULL, '2025-11-01 00:09:37'),
(32, 'Diseño e implementación de portal web institucional', 'Este trabajo presenta el diseño e implementación de un portal web institucional para la Universidad Interserrana del Estado de Puebla, con el objetivo de mejorar la comunicación y el acceso a la información para estudiantes y docentes.', 'tesis_8786fde5f0.pdf', '2021-05-01', 'portal web, tecnología informática, usabilidad, interfaz gráfica, base de datos, PHP, CSS, JavaScript', 4, 2, 1, 2, 3, 1001, 1, NULL, '2025-11-04 05:22:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `fecha_registro` date NOT NULL,
  `estado_usuario` enum('activo','inactivo') DEFAULT 'activo',
  `ultimo_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `correo`, `contrasena`, `id_rol`, `fecha_registro`, `estado_usuario`, `ultimo_login`) VALUES
(7, 'alan', 'brayan36alexander@gmail.com', '$2y$10$LzcIk37vV9ja2BaTQxVMbeBJTjMX4HZ/sJSzgKzgoEf6tHgE8xENC', 3, '2025-09-24', 'activo', NULL),
(13, 'josue Cabrera Dominguez', 'jocados452@gmail.com', '$2y$10$FWwXHKumh6/fxNrtgsPDEOJvY/GtNV31GIWay2Ur/AhOJS6.MQ45y', 2, '2025-09-30', 'activo', NULL),
(1000, 'kyo', 'brayan256alexander@gmail.com', '$2y$10$760frxr1h0iG2Nh0N1wINu1v3NgYjPvaYmp7O0pWMPjB.E9IThy86', 2, '2025-10-11', 'activo', NULL),
(1001, 'pamela herrera arroyo', 'pameherrera0201@gmail.com', '$2y$10$IlUqqdpsUXPy7e.m18g18.Ka4x5e7H6PKSyN8TgOMatFvjYrWmCk.', 1, '2025-10-21', 'activo', NULL),
(1002, 'jose carlos', 'barrientosbonillajosecarlos@gmail.com', '$2y$10$a2MFpP9bsjNW0jCcSDyqA.0MkF.li3m1z7bCS7Y9GI97m9nO6dlES', 3, '2025-10-27', 'activo', NULL);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_estadisticas_tesis`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_estadisticas_tesis` (
);

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_estadisticas_tesis`
--
DROP TABLE IF EXISTS `vista_estadisticas_tesis`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_estadisticas_tesis`  AS SELECT `t`.`id_tesis` AS `id_tesis`, `t`.`titulo` AS `titulo`, count(distinct `c`.`id_comentario`) AS `total_comentarios`, count(distinct `f`.`id_favorito`) AS `total_favoritos` FROM ((`tesis` `t` left join `comentarios_tesis` `c` on(`t`.`id_tesis` = `c`.`id_tesis`)) left join `favoritos_usuario` `f` on(`t`.`id_tesis` = `f`.`id_tesis`)) WHERE `t`.`id_estado` = 1 GROUP BY `t`.`id_tesis`, `t`.`titulo` ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asesores`
--
ALTER TABLE `asesores`
  ADD PRIMARY KEY (`id_asesor`),
  ADD UNIQUE KEY `nombre_completo` (`nombre_completo`);

--
-- Indices de la tabla `autores`
--
ALTER TABLE `autores`
  ADD PRIMARY KEY (`id_autor`),
  ADD UNIQUE KEY `nombre_completo` (`nombre_completo`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `comentarios_tesis`
--
ALTER TABLE `comentarios_tesis`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `configuracion_pie`
--
ALTER TABLE `configuracion_pie`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `email_verifications`
--
ALTER TABLE `email_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email_created` (`email`,`created_at`);

--
-- Indices de la tabla `estado_tesis`
--
ALTER TABLE `estado_tesis`
  ADD PRIMARY KEY (`id_estado`);

--
-- Indices de la tabla `favoritos_usuario`
--
ALTER TABLE `favoritos_usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_tesis` (`id_tesis`,`id_usuario`);

--
-- Indices de la tabla `metadatos_tesis`
--
ALTER TABLE `metadatos_tesis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_metadatos_tesis_tesis` (`id_tesis`);

--
-- Indices de la tabla `opciones`
--
ALTER TABLE `opciones`
  ADD PRIMARY KEY (`id_opciones`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_token_hash` (`token_hash`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `roles_autor`
--
ALTER TABLE `roles_autor`
  ADD PRIMARY KEY (`id_rol_autor`),
  ADD UNIQUE KEY `rol` (`rol`);

--
-- Indices de la tabla `tesis`
--
ALTER TABLE `tesis`
  ADD PRIMARY KEY (`id_tesis`),
  ADD KEY `fk_tesis_autor` (`id_autor`),
  ADD KEY `fk_tesis_rol_autor` (`id_rol_autor`),
  ADD KEY `fk_tesis_asesor_int` (`id_asesor_interno`),
  ADD KEY `fk_tesis_asesor_ext` (`id_asesor_externo`),
  ADD KEY `fk_tesis_categoria` (`id_categoria`),
  ADD KEY `fk_tesis_usuario_sube` (`id_usuario_sube`),
  ADD KEY `fk_tesis_estado` (`id_estado`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asesores`
--
ALTER TABLE `asesores`
  MODIFY `id_asesor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `autores`
--
ALTER TABLE `autores`
  MODIFY `id_autor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `comentarios_tesis`
--
ALTER TABLE `comentarios_tesis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `email_verifications`
--
ALTER TABLE `email_verifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `estado_tesis`
--
ALTER TABLE `estado_tesis`
  MODIFY `id_estado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `favoritos_usuario`
--
ALTER TABLE `favoritos_usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `metadatos_tesis`
--
ALTER TABLE `metadatos_tesis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `opciones`
--
ALTER TABLE `opciones`
  MODIFY `id_opciones` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `roles_autor`
--
ALTER TABLE `roles_autor`
  MODIFY `id_rol_autor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tesis`
--
ALTER TABLE `tesis`
  MODIFY `id_tesis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1003;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `metadatos_tesis`
--
ALTER TABLE `metadatos_tesis`
  ADD CONSTRAINT `fk_metadatos_tesis_tesis` FOREIGN KEY (`id_tesis`) REFERENCES `tesis` (`id_tesis`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tesis`
--
ALTER TABLE `tesis`
  ADD CONSTRAINT `fk_tesis_asesor_ext` FOREIGN KEY (`id_asesor_externo`) REFERENCES `asesores` (`id_asesor`),
  ADD CONSTRAINT `fk_tesis_asesor_int` FOREIGN KEY (`id_asesor_interno`) REFERENCES `asesores` (`id_asesor`),
  ADD CONSTRAINT `fk_tesis_autor` FOREIGN KEY (`id_autor`) REFERENCES `autores` (`id_autor`),
  ADD CONSTRAINT `fk_tesis_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`),
  ADD CONSTRAINT `fk_tesis_estado` FOREIGN KEY (`id_estado`) REFERENCES `estado_tesis` (`id_estado`),
  ADD CONSTRAINT `fk_tesis_rol_autor` FOREIGN KEY (`id_rol_autor`) REFERENCES `roles_autor` (`id_rol_autor`),
  ADD CONSTRAINT `fk_tesis_usuario_sube` FOREIGN KEY (`id_usuario_sube`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
