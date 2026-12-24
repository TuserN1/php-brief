USE iot_platform;




CREATE TABLE Locations (Id INT AUTO_INCREMENT PRIMARY KEY ,Name VARCHAR(255),Address VARCHAR(255),Description VARCHAR(255));

CREATE TABLE Devices(Serial INT NOT NULL  AUTO_INCREMENT PRIMARY KEY , Name VARCHAR(255) NOT NULL , Status VARCHAR(255) NOT NULL,LocationId INT, CONSTRAINT fk_Location FOREIGN KEY (LocationId) REFERENCES Locations(Id) );

CREATE TABLE Sensors (Id INT AUTO_INCREMENT PRIMARY KEY,Name VARCHAR(255) NOT NULL ,TYPE VARCHAR(255) NOT NULL ,Unit VARCHAR(255) NOT NULL ,DeviceId INt NOT NULL ,CONSTRAINt fk_Device FOREIGN KEY (DEviceId) REFERENCES Devices(Serial));

CREATE TABLE Measurements (Id INT NOT NULL AUTO_INCREMENT PRIMARY KEY ,Date DATE NOT NULL ,Value INT NOT NULL , SensorId INT NOT NULL ,CONSTRAINT fk_Sensor FOREIGN KEY(SensorId) REFERENCES Sensors(Id) );

CREATE TABLE Groupes (Id INT NOT NULL AUTO_INCREMENT PRIMARY KEY ,Name VARCHAR(255) NOT NULL,Description VARCHAR(255) NOT NULL   );

CREATE TABLE Devices_Groupes (DeviceSerial INT NOT NULL , CONSTRAINT fk_Devices FOREIGN KEY (DeviceSerial) REFERENCES Devices(Serial) , GroupeId INT NOT NULL , CONSTRAINT fk_groupes FOREIGN KEY (GroupeId) REFERENCES Groupes(Id)   );



INSERT INTO Locations (Name, Address, Description) VALUES
('Building A', '12 Industrial Ave', 'Main production floor'),
('Cold Storage', '4 Warehouse Rd', 'Refrigerated goods room'),
('Rooftop', '12 Industrial Ave', 'Weather monitoring station'),
('Server Room', '8 Tech Park Blvd', 'Core network rack area'),
('Loading Bay', '16 Dockside Way', 'Shipping and receiving zone'),
('Substation B', '22 Grid Ln', 'Power distribution enclosure');

INSERT INTO Devices (Name, Status, LocationId) VALUES
('Gateway-01', 'Online', 1),
('CryoNode-02', 'Online', 2),
('SkySense-03', 'Maintenance', 3),
('RackWatch-04', 'Online', 4),
('DockSense-05', 'Online', 5),
('VoltGuard-06', 'Online', 6),
('LineMon-07', 'Offline', 1),
('FreezerHub-08', 'Online', 2);

INSERT INTO Sensors (Name, TYPE, Unit, DeviceId) VALUES
('Temp-A1', 'Temperature', 'C', 1),
('Hum-A1', 'Humidity', '%', 1),
('Temp-C1', 'Temperature', 'C', 2),
('Wind-R1', 'WindSpeed', 'kmh', 3),
('Rain-R2', 'Precipitation', 'mm', 3),
('Temp-S1', 'Temperature', 'C', 4),
('Hum-S1', 'Humidity', '%', 4),
('Door-D1', 'Occupancy', 'count', 5),
('Volt-V1', 'Voltage', 'V', 6),
('Curr-I1', 'Current', 'A', 6),
('Vib-L1', 'Vibration', 'Hz', 7),
('Temp-F1', 'Temperature', 'C', 8);

INSERT INTO Measurements (Date, Value, SensorId) VALUES
('2026-12-18', 21, 1),
('2026-12-19', 22, 1),
('2026-12-20', 22, 1),
('2026-12-21', 24, 1),
('2026-12-22', 23, 1),
('2026-12-19', 52, 2),
('2026-12-20', 54, 2),
('2026-12-21', 55, 2),
('2026-12-22', 53, 2),
('2026-12-19', -19, 3),
('2026-12-20', -18, 3),
('2026-12-21', -18, 3),
('2026-12-22', -20, 3),
('2026-12-20', 14, 4),
('2026-12-21', 27, 4),
('2026-12-22', 19, 4),
('2026-12-21', 2, 5),
('2026-12-22', 0, 5),
('2026-12-20', 19, 6),
('2026-12-21', 20, 6),
('2026-12-22', 18, 6),
('2026-12-21', 41, 7),
('2026-12-22', 40, 7),
('2026-12-21', 12, 8),
('2026-12-22', 15, 8),
('2026-12-21', 230, 9),
('2026-12-22', 229, 9),
('2026-12-21', 48, 10),
('2026-12-22', 51, 10),
('2026-12-20', 60, 11),
('2026-12-21', -21, 12),
('2026-12-22', -22, 12);

INSERT INTO Groupes (Name, Description) VALUES
('Critical', 'High-priority monitoring nodes'),
('Env', 'Environmental telemetry group'),
('Power', 'Electrical and UPS monitoring'),
('Access', 'Entry and logistics sensors'),
('Alerts', 'Nodes with threshold warnings');

INSERT INTO Devices_Groupes (DeviceSerial, GroupeId) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(3, 2),
(4, 1),
(4, 2),
(4, 3),
(5, 4),
(6, 1),
(6, 3),
(7, 5),
(8, 1),
(8, 2),
(8, 5);