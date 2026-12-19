-- ============================================================
-- DocuGuide - MySQL Database (Design A - Official GoI portal)
-- 6 categories matching the design - 16 guides - proofs - steps - FAQs
-- ============================================================

CREATE DATABASE IF NOT EXISTS docuguide CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE docuguide;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS FAVOURITE;
DROP TABLE IF EXISTS ELIGIBILITY_QUESTION;
DROP TABLE IF EXISTS FEEDBACK;
DROP TABLE IF EXISTS FAQ;
DROP TABLE IF EXISTS APPLICATION_STEP;
DROP TABLE IF EXISTS REQUIREMENT;
DROP TABLE IF EXISTS DOCUMENT;
DROP TABLE IF EXISTS CATEGORY;
DROP TABLE IF EXISTS USER;
DROP TABLE IF EXISTS ADMIN;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE IF NOT EXISTS ADMIN (
  adminId      INT AUTO_INCREMENT PRIMARY KEY,
  username     VARCHAR(50)  NOT NULL UNIQUE,
  passwordHash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS USER (
  userId       INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(150) NOT NULL UNIQUE,
  passwordHash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS CATEGORY (
  categoryId   INT AUTO_INCREMENT PRIMARY KEY,
  categoryName VARCHAR(100) NOT NULL UNIQUE,
  description  VARCHAR(255),
  adminId      INT,
  CONSTRAINT fk_category_admin FOREIGN KEY (adminId) REFERENCES ADMIN(adminId)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS DOCUMENT (
  documentId       INT AUTO_INCREMENT PRIMARY KEY,
  documentName     VARCHAR(150) NOT NULL,
  description      TEXT,
  eligibility      TEXT,
  officialUrl      VARCHAR(255),
  sourceUrl        VARCHAR(255),
  lastReviewedDate DATE,
  categoryId       INT,
  adminId          INT,
  CONSTRAINT fk_document_category FOREIGN KEY (categoryId) REFERENCES CATEGORY(categoryId)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_document_admin FOREIGN KEY (adminId) REFERENCES ADMIN(adminId)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS REQUIREMENT (
  requirementId          INT AUTO_INCREMENT PRIMARY KEY,
  requirementDescription TEXT NOT NULL,
  proofType              VARCHAR(100),
  documentId             INT NOT NULL,
  CONSTRAINT fk_requirement_document FOREIGN KEY (documentId) REFERENCES DOCUMENT(documentId)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS APPLICATION_STEP (
  stepId      INT AUTO_INCREMENT PRIMARY KEY,
  stepNumber  INT NOT NULL,
  instruction TEXT NOT NULL,
  documentId  INT NOT NULL,
  CONSTRAINT fk_step_document FOREIGN KEY (documentId) REFERENCES DOCUMENT(documentId)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS FAQ (
  faqId      INT AUTO_INCREMENT PRIMARY KEY,
  question   VARCHAR(255) NOT NULL,
  answer     TEXT NOT NULL,
  documentId INT NOT NULL,
  CONSTRAINT fk_faq_document FOREIGN KEY (documentId) REFERENCES DOCUMENT(documentId)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;


-- Eligibility questions (supports Module 4: Eligibility Checker)
CREATE TABLE IF NOT EXISTS ELIGIBILITY_QUESTION (
  questionId   INT AUTO_INCREMENT PRIMARY KEY,
  documentId   INT NOT NULL,
  question     VARCHAR(255) NOT NULL,
  noteIfNo     VARCHAR(255),
  sortOrder    INT DEFAULT 1,
  CONSTRAINT fk_elig_document FOREIGN KEY (documentId) REFERENCES DOCUMENT(documentId)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS FEEDBACK (
  feedbackId     INT AUTO_INCREMENT PRIMARY KEY,
  message        TEXT NOT NULL,
  submissionDate DATE NOT NULL,
  status         VARCHAR(20) DEFAULT 'New',
  userId         INT,
  adminId        INT,
  CONSTRAINT fk_feedback_user FOREIGN KEY (userId) REFERENCES USER(userId)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_feedback_admin FOREIGN KEY (adminId) REFERENCES ADMIN(adminId)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS FAVOURITE (
  userId     INT NOT NULL,
  documentId INT NOT NULL,
  savedDate  DATE,
  PRIMARY KEY (userId, documentId),
  CONSTRAINT fk_fav_user FOREIGN KEY (userId) REFERENCES USER(userId)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_fav_document FOREIGN KEY (documentId) REFERENCES DOCUMENT(documentId)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
INSERT INTO ADMIN (adminId, username, passwordHash) VALUES
  (1, 'admin', '$2y$12$E72RfqxVv9VH24CRGH8u/um8h0XZtq4zhJQL/k/4gSld3/susuLPa');
INSERT INTO USER (userId, name, email, passwordHash) VALUES
  (1, 'Demo User', 'demo@docuguide.local', '$2y$12$dpdBbredbcRP.zPwxPZsyOG6G0TUPjVgQbddawFg8alMDcs8902lO');

-- Categories exactly as in the chosen design
INSERT INTO CATEGORY (categoryId, categoryName, description, adminId) VALUES
(1, 'Identity Documents',   'Aadhaar, PAN, Voter ID and more', 1),
(2, 'Property Documents',   'Sale Deed, Rent Agreement, Property Tax and more', 1),
(3, 'Vehicle Documents',    'RC, Driving License, Permit and more', 1),
(4, 'Business Documents',   'Registration, GST, Licenses and more', 1),
(5, 'Health Documents',     'Health ID, Medical Certificate, Insurance and more', 1),
(6, 'Education Documents',  'Marksheet, Degree, Transfer Certificate and more', 1);

-- ---------- 1: IDENTITY ----------
INSERT INTO DOCUMENT (documentId, documentName, description, eligibility, officialUrl, sourceUrl, lastReviewedDate, categoryId, adminId) VALUES
(1, 'Aadhaar Card',
 '12-digit identity number from UIDAI - needed for almost every government service.',
 'Indian residents who stayed in India 182+ days in the last 12 months can enrol or update.',
 'https://uidai.gov.in', 'https://uidai.gov.in', '2026-11-20', 1, 1),
(2, 'PAN Card',
 'Permanent Account Number for tax, banking and financial transactions.',
 'Any Indian citizen, minor (via guardian), or company can apply through NSDL or UTIITSL.',
 'https://www.incometax.gov.in', 'https://www.incometax.gov.in', '2026-11-20', 1, 1),
(3, 'Passport',
 'Travel document for international travel; also accepted as identity and address proof.',
 'Indian citizens can apply for fresh, renewal or Tatkal passport service.',
 'https://www.passportindia.gov.in', 'https://www.passportindia.gov.in', '2026-11-20', 1, 1),
(4, 'Voter ID (EPIC)',
 'Voter identity card from the Election Commission for voting.',
 'Indian citizens aged 18 years or above can register as a voter in their constituency.',
 'https://voters.eci.gov.in', 'https://voters.eci.gov.in', '2026-11-20', 1, 1);

-- ---------- 2: PROPERTY ----------
INSERT INTO DOCUMENT (documentId, documentName, description, eligibility, officialUrl, sourceUrl, lastReviewedDate, categoryId, adminId) VALUES
(17, 'Sale Deed',
 'Legal document that transfers ownership of property from seller to buyer.',
 'Property buyer and seller with clear title, agreed sale value and required stamps.',
 'https://igrmaharashtra.gov.in', 'https://igrmaharashtra.gov.in', '2026-11-20', 2, 1),
(18, 'Rent Agreement',
 'Written contract between landlord and tenant stating rent, duration and rules.',
 'Landlord and tenant agreeing on terms; 11-month agreements are common and registrable.',
 'https://freesearchigrservice.maharashtra.gov.in', 'https://freesearchigrservice.maharashtra.gov.in', '2026-11-20', 2, 1),
(19, 'Property Tax Receipt',
 'Proof that property tax has been paid to the local municipal authority.',
 'Property owners within municipal limits must pay annual property tax.',
 'https://muncipalities.gov.in', 'https://muncipalities.gov.in', '2026-11-20', 2, 1);

-- ---------- 3: VEHICLE ----------
INSERT INTO DOCUMENT (documentId, documentName, description, eligibility, officialUrl, sourceUrl, lastReviewedDate, categoryId, adminId) VALUES
(9, 'Driving License',
 'Legal permission to drive on Indian roads - learner license first, then permanent.',
 '18+ for geared vehicles; 16-18 for gearless 50cc with guardian consent.',
 'https://parivahan.gov.in', 'https://parivahan.gov.in', '2026-11-20', 3, 1),
(10, 'Vehicle Registration (RC)',
 'Registration certificate proving your vehicle is legally registered.',
 'Vehicle owner with invoice, insurance, PUC and address proof.',
 'https://parivahan.gov.in', 'https://parivahan.gov.in', '2026-11-20', 3, 1);

-- ---------- 4: BUSINESS ----------
INSERT INTO DOCUMENT (documentId, documentName, description, eligibility, officialUrl, sourceUrl, lastReviewedDate, categoryId, adminId) VALUES
(11, 'GST Registration',
 'Goods and Services Tax registration for businesses crossing the turnover limit.',
 'Businesses above the threshold, e-commerce sellers, inter-state suppliers, voluntary registrants.',
 'https://www.gst.gov.in', 'https://www.gst.gov.in', '2026-11-20', 4, 1),
(12, 'Udyam Registration',
 'MSME registration (formerly Udyog Aadhaar) - unlocks government schemes and benefits.',
 'Micro, small and medium enterprises as per MSME investment and turnover definition.',
 'https://udyamregistration.gov.in', 'https://udyamregistration.gov.in', '2026-11-20', 4, 1);

-- ---------- 5: HEALTH ----------
INSERT INTO DOCUMENT (documentId, documentName, description, eligibility, officialUrl, sourceUrl, lastReviewedDate, categoryId, adminId) VALUES
(14, 'Ayushman Bharat (PM-JAY)',
 'Health cover up to Rs.5 lakh per family per year at empanelled hospitals.',
 'Families listed in SECC database / state beneficiary lists as per PM-JAY rules.',
 'https://pmjay.gov.in', 'https://pmjay.gov.in', '2026-11-20', 5, 1),
(20, 'ABHA Health ID',
 '14-digit Ayushman Bharat Health Account - your digital health record identity.',
 'Any resident of India aged 18+ (guardian can create for minors) with a mobile number.',
 'https://abha.abdm.gov.in', 'https://abha.abdm.gov.in', '2026-11-20', 5, 1);

-- ---------- 6: EDUCATION ----------
INSERT INTO DOCUMENT (documentId, documentName, description, eligibility, officialUrl, sourceUrl, lastReviewedDate, categoryId, adminId) VALUES
(15, 'National Scholarship',
 'Central scholarships for students - pre-matric, post-matric, merit-cum-means.',
 'Students meeting income and category criteria with valid institution admission.',
 'https://scholarships.gov.in', 'https://scholarships.gov.in', '2026-11-20', 6, 1),
(21, 'SSC / HSC Marksheet',
 'Official marksheet from Maharashtra State Board after 10th or 12th examination.',
 'Students who appeared for the SSC or HSC examination of the Maharashtra State Board.',
 'https://www.mahahsscboard.in', 'https://www.mahahsscboard.in', '2026-11-20', 6, 1),
(22, 'Transfer Certificate (TC)',
 'School leaving / transfer certificate when you change schools.',
 'Students leaving a school after completion or transfer of studies.',
 'https://www.maharashtra.gov.in', 'https://www.maharashtra.gov.in', '2026-11-20', 6, 1);

-- ---------- REQUIREMENTS ----------
INSERT INTO REQUIREMENT (requirementId, requirementDescription, proofType, documentId) VALUES
(1,'Passport / PAN / Voter ID / Driving License','Identity proof',1),
(2,'Passport / Bank passbook / Voter ID / Electricity bill','Address proof',1),
(3,'Birth Certificate / Passport / 10th marksheet','Date of birth proof',1),
(4,'Aadhaar / Passport / Voter ID','Identity proof',2),
(5,'Date of birth proof (Aadhaar / Passport / 10th)','Date of birth proof',2),
(6,'Recent passport-size photograph','Photograph',2),
(7,'Aadhaar / PAN / Voter ID','Identity proof',3),
(8,'Birth Certificate / 10th marksheet / Passport','Date of birth proof',3),
(9,'Aadhaar / Passport / Electricity bill / Rent agreement','Address proof',3),
(10,'Aadhaar card','Identity proof',4),
(11,'Electricity bill / Bank passbook / Rent agreement','Address proof',4),
(12,'Property title documents and previous sale deeds','Title documents',17),
(13,'Aadhaar / PAN of buyer and seller','Identity proof',17),
(14,'Passport-size photographs of buyer and seller','Photograph',17),
(15,'Aadhaar of landlord and tenant','Identity proof',18),
(16,'Property proof of landlord (tax receipt / index)','Property proof',18),
(17,'Passport-size photographs of both parties','Photograph',18),
(18,'Previous property tax receipt','Old receipt',19),
(19,'Aadhaar / property documents','Identity & property proof',19),
(20,'Mobile number linked with Aadhaar','Mobile / e-KYC',19),
(21,'Aadhaar / PAN / Voter ID','Identity proof',9),
(22,'Birth Certificate / 10th marksheet','Age proof',9),
(23,'Passport-size photograph','Photograph',9),
(24,'Vehicle invoice / Form 22','Purchase invoice',10),
(25,'Insurance certificate (valid)','Insurance proof',10),
(26,'PUC (Pollution Under Control) certificate','PUC certificate',10),
(27,'Aadhaar / PAN of proprietor or company','Identity proof',11),
(28,'PAN of business / business address proof','Business PAN & address',11),
(29,'Bank account details of the business','Bank account proof',11),
(30,'Aadhaar of entrepreneur','Identity proof',12),
(31,'PAN of entrepreneur / business','PAN',12),
(32,'Details of investment and turnover (self-declared)','Business details',12),
(33,'Aadhaar card of beneficiary','Identity proof',14),
(34,'Family ID / ration card / SECC reference','Beneficiary reference',14),
(35,'Recent photograph','Photograph',14),
(36,'Aadhaar card with mobile number','Identity proof',20),
(37,'Mobile OTP for verification','Mobile OTP',20),
(38,'Any existing health record (optional)','Health record (optional)',20),
(39,'Aadhaar card','Identity proof',15),
(40,'Previous marksheet and admission / bonafide proof','Academic proof',15),
(41,'Family income certificate','Income proof',15),
(42,'Aadhaar / School ID','Identity proof',21),
(43,'Examination hall ticket / roll number','Exam details',21),
(44,'School leaving certificate','Previous schooling proof',22),
(45,'Aadhaar of student','Identity proof',22),
(46,'Parent / guardian request letter','Request letter',22);

-- ---------- STEPS ----------
INSERT INTO APPLICATION_STEP (stepId, stepNumber, instruction, documentId) VALUES
(1,1,'Find the nearest authorised Aadhaar enrolment centre on the UIDAI website.',1),
(2,2,'Carry original identity, address and date-of-birth proofs to the centre.',1),
(3,3,'Fill the enrolment form and give photo, fingerprints and iris scan.',1),
(4,4,'Collect the acknowledgement slip with the Enrolment ID.',1),
(5,5,'Track status on uidai.gov.in and download e-Aadhaar when ready.',1),
(6,1,'Apply online through the Income Tax portal or NSDL/UTIITSL.',2),
(7,2,'Fill personal details and pay the fee online.',2),
(8,3,'Complete e-KYC using Aadhaar OTP where available.',2),
(9,4,'Receive e-PAN digitally; physical PAN is posted to your address.',2),
(10,1,'Register on passportindia.gov.in and fill the online application.',3),
(11,2,'Pay the fee and book an appointment at a Passport Seva Kendra.',3),
(12,3,'Visit PSK with original documents - verification, photo and interview.',3),
(13,4,'Track status online; passport is delivered by post.',3),
(14,1,'Register on the Election Commission voter portal with Aadhaar and mobile.',4),
(15,2,'Fill Form 6 (new voter) with address and identity details.',4),
(16,3,'Verification by the Booth Level Officer at your address.',4),
(17,4,'After approval, the EPIC voter card is generated and delivered.',4),
(18,1,'Draft the sale agreement with terms, price and property details.',17),
(19,2,'Pay stamp duty and registration fee as per state rates.',17),
(20,3,'Book an appointment at the Sub-Registrar office (or use IGR e-registration).',17),
(21,4,'Both parties sign with two witnesses; biometrics and photo captured.',17),
(22,5,'Collect the registered sale deed; check IGR portal for the index entry.',17),
(23,1,'Draft the rent agreement with rent, deposit, duration and rules.',18),
(24,2,'Pay stamp duty (e-stamp) for the agreement value / duration.',18),
(25,3,'Register online or at the Sub-Registrar if required by state rules.',18),
(26,4,'Both parties sign; keep certified copies for both sides.',18),
(27,1,'Check the due amount on your municipal corporation website.',19),
(28,2,'Pay online (net banking / UPI) or at the municipal office.',19),
(29,3,'Download or collect the official tax receipt immediately.',19),
(30,4,'Save the receipt - it is needed for property deals and loans.',19),
(31,1,'Apply for a learner license on parivahan.gov.in or at the RTO.',9),
(32,2,'Pass the learner license test (or show a valid driving school certificate).',9),
(33,3,'After 180 days (max), apply for the permanent driving license.',9),
(34,4,'Give the driving test at the RTO; pass to receive the permanent license.',9),
(35,1,'Register the vehicle at the RTO through the dealer or Vahan portal.',10),
(36,2,'Submit invoice, insurance, PUC and identity/address proofs.',10),
(37,3,'Pay road tax and registration fees.',10),
(38,4,'Inspection (if required) and RC generation; collect RC book.',10),
(39,1,'Check turnover and whether GST registration is mandatory.',11),
(40,2,'Apply on gst.gov.in with PAN, Aadhaar, bank and address details.',11),
(41,3,'Complete Aadhaar authentication and officer verification.',11),
(42,4,'Receive GSTIN and the registration certificate digitally.',11),
(43,1,'Open udyamregistration.gov.in - main form needs no login.',12),
(44,2,'Enter Aadhaar and verify with OTP.',12),
(45,3,'Fill investment, turnover and activity details (self-declared).',12),
(46,4,'Download the Udyam certificate immediately after submission.',12),
(47,1,'Check if your family is in the PM-JAY beneficiary list on pmjay.gov.in.',14),
(48,2,'Create an account with Aadhaar and mobile number.',14),
(49,3,'Complete e-KYC and download the Ayushman card.',14),
(50,4,'Show the card at any empanelled hospital for cashless treatment.',14),
(51,1,'Open abha.abdm.gov.in and click Create ABHA Number.',20),
(52,2,'Verify mobile number with OTP.',20),
(53,3,'Enter Aadhaar details for identity verification (e-KYC).',20),
(54,4,'Download the ABHA card; link existing health records if you want.',20),
(55,1,'Open scholarships.gov.in and register as a student.',15),
(56,2,'Fill the application for the scheme you are eligible for.',15),
(57,3,'Upload marksheet, income certificate, bank and caste documents.',15),
(58,4,'Institute verifies; ministry disburses the scholarship to your bank.',15),
(59,1,'Result declared - download marksheet from mahahsscboard.in.',21),
(60,2,'Use your roll number and seat number to log in.',21),
(61,3,'Download the digital marksheet and verify with the QR code.',21),
(62,4,'Order additional certified copies online if needed.',21),
(63,1,'Request a TC from the school office when you leave the school.',22),
(64,2,'Fill the school leaving form with reason for transfer.',22),
(65,3,'School issues the signed and stamped Transfer Certificate.',22),
(66,4,'Submit the TC to the new school within the admission deadline.',22);

-- ---------- FAQs ----------
INSERT INTO FAQ (faqId, question, answer, documentId) VALUES
(1,'Is Aadhaar enrolment free?','Enrolment and most updates at authorised centres are free.',1),
(2,'How long does e-Aadhaar take?','Usually a few days to 2-3 weeks; download anytime from uidai.gov.in.',1),
(3,'Can a minor get a PAN card?','Yes - a guardian can apply for a minor; a separate PAN is issued after 18.',2),
(4,'How long does a normal passport take?','Usually 1-3 weeks after PSK verification; Tatkal is faster with extra fee.',3),
(5,'Can I vote from two places?','No - one person can be registered in only one constituency.',4),
(6,'Is stamp duty mandatory for sale deed?','Yes - sale deeds must be on stamped paper / e-stamp and registered.',17),
(7,'Is an 11-month rent agreement valid?','Yes - common practice; registration is required in many states for longer leases.',18),
(8,'How do I pay property tax online?','Most municipal portals accept UPI/net banking; the receipt is instant.',19),
(9,'Can I learn on a geared motorcycle at 17?','No - permanent geared license starts at 18. 16-18 is only gearless 50cc.',9),
(10,'Is PUC mandatory for RC?','Yes - a valid PUC certificate is required for registration and driving.',10),
(11,'Do I need a CA for GST registration?','No - you can self-register on gst.gov.in; professional help is optional.',11),
(12,'Is Udyam registration free?','Yes - free on the government portal. Beware of sites that charge fees.',12),
(13,'Is PM-JAY free?','Yes - eligible families pay nothing; treatment at empanelled hospitals is cashless.',14),
(14,'Can I create ABHA without Aadhaar?','Aadhaar is the standard way; some alternatives exist but Aadhaar e-KYC is easiest.',20),
(15,'Can I apply for more than one scholarship?','Generally one central scholarship per student - read each scheme rules.',15),
(16,'Is the digital marksheet valid?','Yes - downloaded marksheets with QR verification are accepted widely.',21),
(17,'How long does a school take to issue a TC?','Usually a few working days after the request; collect before the new admission date.',22);


-- ---------- ELIGIBILITY QUESTIONS (Module 4) ----------
INSERT INTO ELIGIBILITY_QUESTION (documentId, question, noteIfNo, sortOrder) VALUES
(1, 'Are you an Indian resident who stayed in India 182+ days in the last 12 months?', 'You may not be eligible for Aadhaar as a resident - check UIDAI rules for NRI/foreigner enrolment.', 1),
(1, 'Do you have any approved identity proof (Passport / PAN / Voter ID / DL)?', 'Get an identity proof first - Aadhaar needs at least one approved ID.', 1),
(2, 'Do you have a PAN-linked mobile number or Aadhaar for e-KYC?', 'You can still apply offline via NSDL/UTIITSL with documents at a centre.', 1),
(2, 'Are you an Indian citizen, company, or NRI with Indian income?', 'PAN is mainly for persons with Indian taxable income - check Income Tax rules.', 1),
(3, 'Are you an Indian citizen?', 'Passports are issued to Indian citizens only.', 1),
(3, 'Do you have proof of date of birth (Birth Certificate / 10th marksheet)?', 'Get a date-of-birth proof first - it is mandatory for a passport.', 1),
(4, 'Are you an Indian citizen aged 18 years or above?', 'You can register at 18+; some states allow form 6 for 18+ on qualifying date.', 1),
(4, 'Do you have proof of residence in the constituency?', 'You need an address proof for the constituency you are registering in.', 1),
(9, 'Are you 18 years or older?', 'At 16-18 you can only apply for a gearless vehicle up to 50cc with guardian consent.', 1),
(9, 'Do you have a valid learner licence (or are you applying for one first)?', 'Apply for a learner licence first - permanent DL requires a valid LL.', 1),
(9, 'Do you have identity, age proof and a passport photo?', 'Collect identity proof, age proof and photo before applying.', 1),
(11, 'Is your annual turnover above the GST threshold, or do you supply inter-state / e-commerce?', 'Below threshold intra-state businesses may not need GST - check with a chartered accountant.', 1),
(11, 'Do you have PAN, Aadhaar, bank account and business address proof?', 'Arrange PAN, Aadhaar, bank and address proofs before starting the GST application.', 1),
(12, 'Is your enterprise a micro, small or medium business as per MSME definition?', 'Check investment/turnover limits on udyamregistration.gov.in.', 1),
(14, 'Is your family in the PM-JAY / SECC beneficiary list?', 'Check your name on pmjay.gov.in - only listed families get the cover.', 1),
(15, 'Are you a student with family income within the scheme limit?', 'Check the income limit of your specific scholarship scheme.', 1),
(15, 'Do you have an admission / bonafide student proof from your institution?', 'Get a bonafide or admission proof from your school/college first.', 1),
(17, 'Do both buyer and seller have identity proofs and clear property title documents?', 'Clear title and IDs are mandatory for sale deed registration.', 1),
(19, 'Are you the owner (or authorised person) of a property within municipal limits?', 'Only property owners within municipal limits pay property tax.', 1),
(20, 'Do you have a mobile number linked with Aadhaar?', 'Link your mobile with Aadhaar first - OTP is needed for ABHA creation.', 1),
(21, 'Did you appear for the SSC/HSC exam of the Maharashtra State Board?', 'Marksheets are issued by the board you appeared for - check your board.', 1);

INSERT INTO FEEDBACK (message, submissionDate, status, userId, adminId) VALUES
('Search and guides are very clear. Thank you!','2026-11-20','Reviewed',1,1),
('Please add more property documents.','2026-11-22','New',NULL,NULL);

INSERT INTO FAVOURITE (userId, documentId, savedDate) VALUES
(1,1,'2026-11-20'),
(1,3,'2026-11-20');
