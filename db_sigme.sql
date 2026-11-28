-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2026 a las 04:06:31
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `db_sigme`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblequipobiomedico`
--

CREATE TABLE `tblequipobiomedico` (
  `EquId_equipo` int(11) NOT NULL,
  `EquNombre` varchar(100) NOT NULL,
  `EquSerie` varchar(50) NOT NULL,
  `EquMarca` varchar(50) NOT NULL,
  `EquModelo` varchar(50) NOT NULL,
  `EquCodigo` varchar(50) NOT NULL,
  `EquSede` varchar(50) NOT NULL,
  `EquUbicacion` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tblequipobiomedico`
--

INSERT INTO `tblequipobiomedico` (`EquId_equipo`, `EquNombre`, `EquSerie`, `EquMarca`, `EquModelo`, `EquCodigo`, `EquSede`, `EquUbicacion`) VALUES
(1, 'Osciloscopio Digital', 'TK-98412', 'Tektronixx', 'TBS1052B', 'EQ-001', 'Sede Central', 'Laboratorio 1'),
(2, 'Multímetro Digital', 'FL-44210', 'Fluke', '87V', 'EQ-002', 'Sede Norte', 'Taller Electrónico'),
(3, 'Fuente de Poder DC', 'GW-11029', 'GW Instek', 'GPS-3030', 'EQ-003', 'Sede Sur', 'Laboratorio 2'),
(4, 'Generador de Funciones', 'BK-55201', 'B&K Precision', '4040B', 'EQ-004', 'Sede Central', 'Banco de Pruebas A'),
(5, 'Analizador de Espectros', 'RS-77341', 'Rohde & Schwarz', 'FPC1000', 'EQ-005', 'Sede Norte', 'Laboratorio de RF'),
(6, 'Pinza Amperimétrica', 'FL-88390', 'Fluke', '376 FC', 'EQ-006', 'Sede Sur', 'Mantenimiento General'),
(7, 'Termómetro Infrarrojo', 'FL-11928', 'Fluke', '62 MAX+', 'EQ-007', 'Sede Central', 'Calidad y Metrología'),
(8, 'Desfibrilador Externo', 'PH-33411', 'Philips', 'HeartStart XL', 'EQ-008', 'Sede Central', 'Urgencias - Sala 1'),
(9, 'Electrocardiógrafo', 'GE-99201', 'GE Healthcare', 'MAC 2000', 'EQ-009', 'Sede Norte', 'Cardiología'),
(10, 'Monitor de Signos Vitales', 'MD-44120', 'Mindray', 'iMEC 12', 'EQ-010', 'Sede Sur', 'UCI - Cama 3'),
(11, 'Bomba de Infusión', 'AL-77392', 'Alaris', 'GH Plus', 'EQ-011', 'Sede Central', 'Pediatría'),
(12, 'Máquina de Anestesia', 'DT-11204', 'Datex-Ohmeda', 'Aespire View', 'EQ-012', 'Sede Norte', 'Quirófano 2'),
(13, 'Ventilador Mecánico', 'HM-55610', 'Hamilton Medical', 'Hamilton-C6', 'EQ-013', 'Sede Sur', 'UCI - Cama 1'),
(14, 'Centrífuga de Laboratorio', 'EP-33821', 'Eppendorf', 'Centrifuge 5810R', 'EQ-014', 'Sede Central', 'Laboratorio Clínico'),
(15, 'Autoclave de Mesa', 'TU-22019', 'Tuttnauer', '3870EL', 'EQ-015', 'Sede Norte', 'Central de Esterilización'),
(16, 'Ecógrafo Portátil', 'SN-88410', 'Sonosite', 'Edge II', 'EQ-016', 'Sede Sur', 'Imagenología'),
(17, 'Incubadora Neonatal', 'GE-66230', 'GE Healthcare', 'Giraffe OmniBed', 'EQ-017', 'Sede Central', 'Neonatos - Cama 2'),
(18, 'Electrobisturí', 'CO-11983', 'Covidien', 'Force Triad', 'EQ-018', 'Sede Norte', 'Quirófano 1'),
(19, 'Lámpara Cielítica', 'MA-44910', 'Getinge', 'PowerLED', 'EQ-019', 'Sede Sur', 'Quirófano 3'),
(20, 'Oxímetro de Pulso', 'MAS-7721', 'Masimo', 'Rad-97', 'EQ-020', 'Sede Central', 'Hospitalización - Piso 2'),
(21, 'Glucómetro Portátil', 'ROH-3321', 'Roche', 'Accu-Chek Inform II', 'EQ-021', 'Sede Norte', 'Urgencias - Triage'),
(22, 'Negatoscopio LED', 'MED-1102', 'MedVision', 'NV-2LED', 'EQ-022', 'Sede Sur', 'Consultorio 4'),
(23, 'Audiómetro Clínico', 'MAI-5541', 'Maico', 'MA 41', 'EQ-023', 'Sede Central', 'Otorrinolaringología'),
(24, 'Espirómetro Digital', 'NDD-8821', 'NDD', 'EasyOne Air', 'EQ-024', 'Sede Norte', 'Neumología'),
(25, 'Impedanciometría', 'INT-9910', 'Interacoustics', 'Titan', 'EQ-025', 'Sede Sur', 'Audiología'),
(26, 'Balanza Pediátrica', 'SECA-112', 'Seca', '354', 'EQ-026', 'Sede Central', 'Crecimiento y Desarrollo'),
(27, 'Tallimetro Digital', 'SECA-443', 'Seca', '264', 'EQ-027', 'Sede Norte', 'Medicina General'),
(28, 'Camilla Hidráulica', 'STR-7761', 'Stryker', 'Summit', 'EQ-028', 'Sede Sur', 'Recuperación'),
(29, 'Silla de Ruedas', 'INV-3321', 'Invacare', 'Action 3 NG', 'EQ-029', 'Sede Central', 'Admisiones y Urgencias'),
(30, 'Negatoscopio de un cuerpo', 'MED-1105', 'MedVision', 'NV-1LED', 'EQ-030', 'Sede Norte', 'Consultorio 12'),
(31, 'Analizador de Gases Arteriales', 'RAD-991', 'Radiometer', 'ABL800 FLEX', 'EQ-031', 'Sede Sur', 'Laboratorio de Urgencias'),
(32, 'Esfingomanómetro aneroide', 'WEL-554', 'Welch Allyn', 'Tycos 767', 'EQ-032', 'Sede Central', 'Enfermería Piso 3'),
(33, 'Fonendoscopio Cardiológico', 'LIT-882', '3M Littmann', 'Master Cardiology', 'EQ-033', 'Sede Norte', 'Cardiología Pediátrica'),
(34, 'Negatoscopio clínico', 'MED-1108', 'MedVision', 'NV-3LED', 'EQ-034', 'Sede Sur', 'Sala de Rayos X'),
(35, 'Holter de Presión Arterial', 'SPAC-221', 'Spacelabs', 'OnTrak', 'EQ-035', 'Sede Central', 'Cardiodiagnóstico'),
(36, 'Holter de Ritmo Cardíaco', 'DEH-441', 'DMS', 'CardioScan', 'EQ-036', 'Sede Norte', 'Holter y Monitoreo'),
(37, 'Electroencefalógrafo', 'NI-7712', 'Nihon Kohden', 'EEG-1200', 'EQ-037', 'Sede Sur', 'Neurología'),
(38, 'Torre de Laparoscopia', 'OLY-9921', 'Olympus', 'Visera Elite', 'EQ-038', 'Sede Central', 'Quirófano Central'),
(39, 'Microscopio Binocular', 'OLY-3321', 'Olympus', 'CX23', 'EQ-039', 'Sede Norte', 'Patología'),
(40, 'Bao María de Laboratorio', 'MEM-1191', 'Memmert', 'WNB 14', 'EQ-040', 'Sede Sur', 'Banco de Sangre'),
(41, 'Agitador de Kline', 'BOI-5521', 'Boeco', 'OS-10', 'EQ-041', 'Sede Central', 'Serología'),
(42, 'Espectrofotómetro UV-Vis', 'THE-8821', 'Thermo Fisher', 'Genesys 150', 'EQ-042', 'Sede Norte', 'Química Sanguínea'),
(43, 'Refrigerador para Reactivos', 'HAI-4421', 'Haier', 'HYC-390', 'EQ-043', 'Sede Sur', 'Cadena de Frío'),
(44, 'Congelador de Bajas Temperaturas', 'PAN-661', 'Panasonic', 'MDF-U53V', 'EQ-044', 'Sede Central', 'Laboratorio Genética'),
(45, 'Fluxómetro de Oxígeno', 'OX-1121', 'Oxymed', 'FM-15L', 'EQ-045', 'Sede Norte', 'Red de Gases Medicinales'),
(46, 'Regulador de Vacío', 'MED-771', 'Medclair', 'VC-500', 'EQ-046', 'Sede Sur', 'Central de Succión'),
(47, 'Laringoscopio de Fibra Óptica', 'WEL-331', 'Welch Allyn', 'Macintosh Set', 'EQ-047', 'Sede Central', 'Carro de Paro - Urgencias'),
(48, 'Negatoscopio Portátil', 'MED-1199', 'MedVision', 'NV-P1', 'EQ-048', 'Sede Norte', 'Atención Domiciliaria'),
(49, 'Bomba de Alimentación Enteral', 'KANG-441', 'Cardinal Health', 'Kangaroo Joey', 'EQ-049', 'Sede Sur', 'Nutrición Clínica'),
(50, 'Desfibrilador Manual y DEA', 'ZOL-9981', 'Zol', 'R Series', 'EQ-050', 'Sede Central', 'Unidad de Reanimación'),
(51, 'Osciloscopio Digital', '12585h', 'fluke', '28E', 'EQ-051', 'Laboratorio de Metrología', 'departamento tecnico'),
(55, 'Multímetro Digital', 'gfgfd', 'ghg', 'FGS', 'EQ-053', 'Sede Central', 'departamento tecnico'),
(56, 'Osciloscopio Digital', '12585h', 'ghg', 'FGS', 'EQ-054', 'Sede Central', 'departamento tecnico'),
(57, 'Osciloscopio Digital', '12585h', 'ghg', 'gfdsg', 'EQ-055', 'Sede Central', 'departamento tecnico'),
(58, 'Multímetro Digital', '1235g', 'fluke', 'FGS', 'EQ-056', 'Sede Central', 'departamento tecnico'),
(59, 'Pinza Amperimétrica', '1235g', 'fluke', 'FGS', 'EQ-057', 'Sede Norte', 'departamento tecnico'),
(60, 'Osciloscopio Digital', '12585h', 'GT', 'gfdsg', 'EQ-058', 'Sede Central', 'departamento tecnico'),
(61, 'Osciloscopio Digital', '12585h', 'ghg', 'FGS', 'EQ-052', 'Sede Central', 'departamento tecnico'),
(62, 'Fuente de Poder DC', '1235g', 'GT', 'FGS', 'EQ-059', 'Sede Central', 'hyy');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblmantenimiento`
--

CREATE TABLE `tblmantenimiento` (
  `MantId_mantenimiento` int(11) NOT NULL,
  `EquId_equipo` int(11) NOT NULL,
  `MantTipoActividad` varchar(50) NOT NULL,
  `MantMes` varchar(20) NOT NULL,
  `MantAnio` int(11) NOT NULL,
  `MantEstado` varchar(20) NOT NULL DEFAULT 'Pendiente',
  `MantObservaciones` text DEFAULT NULL,
  `MantArchivoPdf` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tblmantenimiento`
--

INSERT INTO `tblmantenimiento` (`MantId_mantenimiento`, `EquId_equipo`, `MantTipoActividad`, `MantMes`, `MantAnio`, `MantEstado`, `MantObservaciones`, `MantArchivoPdf`) VALUES
(1, 2, 'Preventivo', 'Noviembre', 2026, 'Terminado', '', NULL),
(2, 1, 'Preventivo', 'Noviembre', 2026, 'Terminado', '', NULL),
(6, 24, 'Verificación', 'Noviembre', 2026, 'Terminado', 'tyjurtjut', NULL),
(7, 4, 'Correctivo', 'Noviembre', 2026, 'Terminado', '', NULL),
(8, 2, 'Preventivo', 'Noviembre', 2026, 'Pendiente', '', NULL),
(9, 2, 'Correctivo', 'Noviembre', 2026, 'Pendiente', NULL, NULL),
(10, 4, 'Preventivo', 'Noviembre', 2026, 'Terminado', 'GKGL', NULL),
(11, 2, 'Correctivo', 'Noviembre', 2026, 'Terminado', 'mantenimiento realizado', NULL),
(12, 6, 'Calificación', 'Noviembre', 2026, 'Terminado', 'CALIFICACION REALIZADA EN 2026-10-30', NULL),
(13, 8, 'Validación', 'Noviembre', 2026, 'Pendiente', NULL, NULL),
(14, 15, 'Calificación', 'Noviembre', 2026, 'Terminado', 'CALIFICACION REALIZADA', NULL),
(15, 55, 'Calibración', 'Noviembre', 2026, 'Terminado', 'FJFGJ', NULL),
(16, 2, 'Preventivo', 'Diciembre', 2026, 'Pendiente', NULL, NULL),
(17, 3, 'Preventivo', 'Diciembre', 2026, 'Pendiente', NULL, NULL),
(18, 3, 'Preventivo', 'Noviembre', 2026, 'Pendiente', NULL, NULL),
(19, 1, 'Preventivo', 'Diciembre', 2026, 'Pendiente', NULL, NULL),
(20, 2, 'Calibración', 'Diciembre', 2026, 'Pendiente', NULL, NULL),
(21, 3, 'Preventivo', 'Diciembre', 2026, 'Pendiente', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblrol`
--

CREATE TABLE `tblrol` (
  `RolId_rol` int(11) NOT NULL,
  `RolNombre_rol` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tblrol`
--

INSERT INTO `tblrol` (`RolId_rol`, `RolNombre_rol`) VALUES
(1, 'administrativo'),
(2, 'tecnico');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblusuario`
--

CREATE TABLE `tblusuario` (
  `UsrId_usuario` int(11) NOT NULL,
  `UsrNombre` varchar(100) NOT NULL,
  `UsrCorreo` varchar(100) NOT NULL,
  `UsrContrasena` varchar(255) NOT NULL,
  `RolId_rol` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tblusuario`
--

INSERT INTO `tblusuario` (`UsrId_usuario`, `UsrNombre`, `UsrCorreo`, `UsrContrasena`, `RolId_rol`) VALUES
(1, 'Mafer Naranjo', 'tecnico@saludvital.com', '1234', 2),
(2, 'Sergio Bernal', 'administrativo@saludvital.com', '1234', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tblequipobiomedico`
--
ALTER TABLE `tblequipobiomedico`
  ADD PRIMARY KEY (`EquId_equipo`),
  ADD UNIQUE KEY `EquCodigo` (`EquCodigo`);

--
-- Indices de la tabla `tblmantenimiento`
--
ALTER TABLE `tblmantenimiento`
  ADD PRIMARY KEY (`MantId_mantenimiento`),
  ADD KEY `EquId_equipo` (`EquId_equipo`);

--
-- Indices de la tabla `tblrol`
--
ALTER TABLE `tblrol`
  ADD PRIMARY KEY (`RolId_rol`);

--
-- Indices de la tabla `tblusuario`
--
ALTER TABLE `tblusuario`
  ADD PRIMARY KEY (`UsrId_usuario`),
  ADD UNIQUE KEY `UsrCorreo` (`UsrCorreo`),
  ADD KEY `fk_usuario_rol` (`RolId_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tblequipobiomedico`
--
ALTER TABLE `tblequipobiomedico`
  MODIFY `EquId_equipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT de la tabla `tblmantenimiento`
--
ALTER TABLE `tblmantenimiento`
  MODIFY `MantId_mantenimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `tblrol`
--
ALTER TABLE `tblrol`
  MODIFY `RolId_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tblusuario`
--
ALTER TABLE `tblusuario`
  MODIFY `UsrId_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tblmantenimiento`
--
ALTER TABLE `tblmantenimiento`
  ADD CONSTRAINT `tblmantenimiento_ibfk_1` FOREIGN KEY (`EquId_equipo`) REFERENCES `tblequipobiomedico` (`EquId_equipo`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `tblusuario`
--
ALTER TABLE `tblusuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`RolId_rol`) REFERENCES `tblrol` (`RolId_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
