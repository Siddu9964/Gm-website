<?php

declare(strict_types=1);

namespace GM\Shared\Data;

/**
 * Authoritative GM Hospitals institutional, clinical specialty, facility,
 * protocol, and seed fallback catalog shared across microservices.
 */
final class HospitalCatalogData
{
    /**
     * @return array<string, mixed>
     */
    public static function hospital(): array
    {
        return [
            'name' => 'GM Hospitals',
            'legal_name' => 'GM Healthcare — A Unit of GM Group',
            'tagline' => 'Precision Medicine. Advanced Tertiary Care.',
            'motto' => 'Quality is never an accident. It is the result of planning, teamwork, and a commitment to excellence.',
            'group_founded' => '1958',
            'founder' => 'Late Sri G. Mallikarjunappa (Former Member of Parliament)',
            'leadership' => [
                [
                    'name' => 'Sri G. M. Lingaraju',
                    'role' => 'Group Chairman, GM Group',
                    'quote' => 'Our mandate in West Bengaluru is clear: deliver tertiary-grade surgical, critical care, and diagnostic precision within reach of every family with clinical integrity and transparent pricing.',
                ],
                [
                    'name' => 'Sri G. M. Prasanna Kumar',
                    'role' => 'Director, GM Group Healthcare',
                    'quote' => 'By integrating board-certified specialists, HEPA laminar-flow surgical suites, and our digital GM_HMS clinical backbone, every patient episode is measurable, safer, and accountable.',
                ],
            ],
            'email' => 'wellness@gmhospitals.in',
            'website' => 'https://gmhospitals.com',
            'emergency_code' => '108 / 112',
            'hms_login_url' => 'http://localhost/GM_HMS/login.php',
            'stats' => [
                [
                    'value' => '2',
                    'suffix' => '',
                    'label' => 'Multi-Specialty Hospitals',
                    'detail' => 'Nagarabhavi & Basaveshwaranagar, Bengaluru',
                ],
                [
                    'value' => '25',
                    'suffix' => '+',
                    'label' => 'Clinical Specialities & Units',
                    'detail' => 'Medical, surgical, ICU, dialysis & diagnostics',
                ],
                [
                    'value' => '100',
                    'suffix' => '+',
                    'label' => 'Expert Doctors & Clinicians',
                    'detail' => 'Senior consultants, intensivists & trauma care',
                ],
                [
                    'value' => '120',
                    'suffix' => 'K+',
                    'label' => 'Patients Treated',
                    'detail' => 'Accredited tertiary care across West Bengaluru',
                ],
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function branches(): array
    {
        return [
            'nagarabhavi' => [
                'slug' => 'nagarabhavi',
                'hms_header' => 'Nagarabhavi',
                'db_name' => 'hmsci',
                'short_name' => 'Nagarabhavi',
                'name' => 'GM Hospitals — Nagarabhavi Flagship',
                'badge' => 'Main Multi-Specialty Campus',
                'address' => '#611 & 612, Nagarabhavi Main Road, 2nd Stage, Vinayaka Layout, Papreddy Palya, Bengaluru – 560072',
                'landmark' => 'Near Papreddy Palya Circle & Nagarabhavi 2nd Stage Main Road',
                'landline' => '080 2301 1600',
                'landline_tel' => '+918023011600',
                'mobile' => '+91 99000 35235',
                'mobile_tel' => '+919900035235',
                'emergency_tel' => '+918023011600',
                'email' => 'wellness@gmhospitals.in',
                'hours_opd' => 'Mon – Sat: 08:30 AM – 08:30 PM | Sun: 09:00 AM – 01:30 PM',
                'hours_er' => 'Open 24 Hours · 365 Days (Emergency, ICU, Lab, CT & Pharmacy)',
                'beds' => '60 Beds (General, Semi-Private, Private Deluxe, Isolation & ICU)',
                'lat' => 12.9668,
                'lng' => 77.5089,
                'map_embed' => 'https://www.openstreetmap.org/export/embed.html?bbox=77.4989%2C12.9588%2C77.5189%2C12.9748&layer=mapnik&marker=12.9668%2C77.5089',
                'directions_url' => 'https://www.google.com/maps/search/?api=1&query=GM+Hospitals+611+612+Nagarabhavi+Main+Road+Bengaluru+560072',
            ],
            'basaveshwaranagar' => [
                'slug' => 'basaveshwaranagar',
                'hms_header' => 'Basaveshwaranagar',
                'db_name' => 'hmsc_basaveshwranagara',
                'short_name' => 'Basaveshwaranagar',
                'name' => 'GM Hospitals — Basaveshwaranagar',
                'badge' => 'West Bengaluru Care Campus',
                'address' => '#335, 8th Main (Siddhaiah Puranik Road), 3rd Stage, 4th Block, Shakthi Ganapathi Nagar, Basaveshwaranagar, Bengaluru – 560079',
                'landmark' => 'Siddhaiah Puranik Road, Shakthi Ganapathi Nagar',
                'landline' => '080 2221 1600',
                'landline_tel' => '+918022211600',
                'mobile' => '+91 99000 03527',
                'mobile_tel' => '+919900003527',
                'emergency_tel' => '+919900003527',
                'email' => 'wellness@gmhospitals.in',
                'hours_opd' => 'Mon – Sat: 08:30 AM – 08:30 PM | Sun: 09:00 AM – 01:30 PM',
                'hours_er' => 'Open 24 Hours · 365 Days (Emergency, Triage, Lab & Pharmacy)',
                'beds' => 'Multi-Specialty Inpatient, Day-Care, Critical Care & Diagnostics',
                'lat' => 12.9882,
                'lng' => 77.5385,
                'map_embed' => 'https://www.openstreetmap.org/export/embed.html?bbox=77.5285%2C12.9802%2C77.5485%2C12.9962&layer=mapnik&marker=12.9882%2C77.5385',
                'directions_url' => 'https://www.google.com/maps/search/?api=1&query=GM+Hospitals+335+Siddhaiah+Puranik+Road+Basaveshwaranagar+Bengaluru+560079',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function centreOfExcellence(): array
    {
        return [
            [
                'title' => 'Cardiology',
                'specialty_slug' => 'cardiology',
                'icon_image' => '/assets/images/coe/cardiology-icon.png',
                'subtitle' => '24*7 Cardiac Triage, 2D Echo & Heart Care',
            ],
            [
                'title' => 'Orthopaedics',
                'specialty_slug' => 'orthopedics',
                'icon_image' => '/assets/images/coe/orthopaedics-icon.png',
                'subtitle' => 'Joint Replacement, Arthroscopy & Trauma',
            ],
            [
                'title' => 'Neurosciences',
                'specialty_slug' => 'neurology-neurosurgery',
                'icon_image' => '/assets/images/coe/neuroscience-icon.png',
                'subtitle' => 'Stroke Protocol, Brain & Spine Care',
            ],
            [
                'title' => 'General & Laparoscopic Surgery',
                'specialty_slug' => 'general-laparoscopic-surgery',
                'icon_image' => '/assets/images/coe/general-surgery-icon.png',
                'subtitle' => 'Minimal Access Keyhole Surgical Suites',
            ],
            [
                'title' => 'Gastroenterology',
                'specialty_slug' => 'gastroenterology',
                'icon_image' => '/assets/images/coe/gastroenterology-icon.png',
                'subtitle' => 'Endoscopy, Liver & Digestive Care',
            ],
            [
                'title' => 'Obstetrics and Gynaecology',
                'specialty_slug' => 'obstetrics-gynecology',
                'icon_image' => '/assets/images/coe/obg-icon.png',
                'subtitle' => 'Maternity, Birthing & Women Wellness',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function specialties(): array
    {
        return [
            [
                'slug' => 'cardiology',
                'code' => 'DEPT-001',
                'name' => 'Cardiology & Cardiac Care',
                'short' => 'Cardiology',
                'category' => 'Super-Specialty',
                'icon' => 'heart-pulse',
                'floor' => '1st Floor · Heart Wing',
                'tagline' => 'Rapid chest-pain triage, non-invasive cardiac diagnostics, and preventive heart failure management.',
                'overview' => 'The Department of Cardiology at GM Hospitals delivers round-the-clock acute coronary stabilization, 2D Echocardiography, TMT, Holter monitoring, hypertension clinics, and post-interventional cardiac rehabilitation.',
                'conditions' => [
                    'Coronary Artery Disease & Angina',
                    'Acute Myocardial Infarction Stabilization',
                    'Heart Failure & Cardiomyopathy',
                    'Arrhythmias & Palpitations',
                    'Resistant Hypertension & Dyslipidemia',
                ],
                'procedures' => [
                    '2D Doppler Echocardiography',
                    '12-Lead Digital ECG & Stress Testing',
                    '24-Hour Holter & ABPM Monitoring',
                    'Thrombolysis & ICU Cardiac Monitoring',
                    'Preventive Lipid & Heart Risk Profiling',
                ],
                'technology' => [
                    'High-Resolution 2D Echo Suite',
                    'Multi-Parameter Coronary ICU Monitors',
                    'Bedside Cardiac Biomarker Panel (Troponin / NT-proBNP)',
                ],
            ],
            [
                'slug' => 'orthopedics',
                'code' => 'DEPT-002',
                'name' => 'Orthopedics & Joint Replacement',
                'short' => 'Orthopedics',
                'category' => 'Surgical Excellence',
                'icon' => 'bone',
                'floor' => 'Ground & 2nd Floor · Bone & Joint Unit',
                'tagline' => 'Precision arthroplasty, arthroscopic sports medicine, complex trauma fixation, and spine care.',
                'overview' => 'Supported by ultra-sterile HEPA laminar-flow operation theatres and digital C-arm fluoroscopy, our Orthopedic & Joint Care center restores pain-free mobility from acute fractures to total knee and hip replacements.',
                'conditions' => [
                    'Severe Osteoarthritis & Rheumatoid Joint Wear',
                    'ACL / Meniscus & Rotator Cuff Sports Injuries',
                    'Complex Polytrauma & Compound Fractures',
                    'Slip Disc, Sciatica & Cervical Spondylosis',
                    'Osteoporosis & Geriatric Hip Fractures',
                ],
                'procedures' => [
                    'Total Knee & Total Hip Replacement (TKR / THR)',
                    'Keyhole Arthroscopic Ligament Reconstruction',
                    'Minimally Invasive Fracture Internal Fixation (ORIF)',
                    'Spine Decompression & Epidural Pain Blocks',
                    'Structured Post-Op Physiotherapy & Gait Rehab',
                ],
                'technology' => [
                    'Zero-Infection Laminar-Flow OT',
                    'High-Frequency Digital X-Ray & CT',
                    'Dedicated Orthopedic Rehabilitation Gym',
                ],
            ],
            [
                'slug' => 'neurology-neurosurgery',
                'code' => 'DEPT-003',
                'name' => 'Neurology & Neurosurgery',
                'short' => 'Neurosciences',
                'category' => 'Super-Specialty',
                'icon' => 'brain',
                'floor' => '2nd Floor · Neurosciences Suite',
                'tagline' => 'Golden-hour stroke care, neuro-trauma surgery, epilepsy clinics, and cranial-spinal microsurgery.',
                'overview' => 'Our integrated Neurosciences team unites neurologists, neurosurgeons, 24*7 CT imaging, and neuro-intensive care to treat acute stroke, traumatic brain injury, seizure disorders, neuropathies, and spinal pathologies.',
                'conditions' => [
                    'Acute Ischemic & Hemorrhagic Stroke',
                    'Traumatic Brain & Spinal Cord Injury',
                    'Epilepsy, Migraine & Chronic Headache Syndromes',
                    'Parkinsonism & Movement Disorders',
                    'Brain Tumors & Disc Herniation',
                ],
                'procedures' => [
                    '24*7 Golden-Hour Stroke Thrombolysis Protocol',
                    'Emergency Craniotomy & Hematoma Evacuation',
                    'Microsurgical Discectomy & Spinal Fixation',
                    'EEG / Nerve Conduction & Neuropathy Workup',
                    'Neuro-ICU Ventilatory & ICP Management',
                ],
                'technology' => [
                    '24*7 Multi-Slice Spiral CT Scanner',
                    'Dedicated Neuro-ICU Ventilators',
                    'Microsurgical Operating Instruments',
                ],
            ],
            [
                'slug' => 'nephrology-urology',
                'code' => 'DEPT-004',
                'name' => 'Nephrology, Dialysis & Urology',
                'short' => 'Nephrology & Urology',
                'category' => 'Super-Specialty',
                'icon' => 'activity',
                'floor' => '1st Floor · Renal & Laser Urology Wing',
                'tagline' => 'Laser kidney stone surgery, prostate endo-urology, chronic kidney care, and monitored dialysis.',
                'overview' => 'Renowned in West Bengaluru for minimally invasive laser urology (RIRS, URSL, PCNL, TURP) alongside comprehensive nephrology care, diabetic nephropathy prevention, and both inpatient and ICU hemodialysis.',
                'conditions' => [
                    'Renal & Ureteric Calculi (Kidney Stones)',
                    'Benign Prostatic Hyperplasia (BPH)',
                    'Chronic Kidney Disease (CKD) & Acute Kidney Injury',
                    'Recurrent Urinary Tract Infections & Strictures',
                    'Urological Cancers & Male Infertility',
                ],
                'procedures' => [
                    'Holmium Laser Lithotripsy (RIRS / URSL)',
                    'Bipolar TURP Prostate Surgery',
                    'Maintenance & Bedside SLED/ICU Hemodialysis',
                    'AV Fistula Creation & Permcath Insertion',
                    'Cystoscopy & Urodynamic Evaluation',
                ],
                'technology' => [
                    'Holmium Laser Endo-Urology Tower',
                    'Dedicated RO-Purified Hemodialysis Stations',
                    'Digital Ultrasound & CT Urography',
                ],
            ],
            [
                'slug' => 'obstetrics-gynecology',
                'code' => 'DEPT-005',
                'name' => 'Obstetrics, Gynecology & Maternity',
                'short' => 'OBG & Maternity',
                'category' => 'Mother & Child',
                'icon' => 'baby',
                'floor' => '2nd Floor · Maternal & Women Wellness Wing',
                'tagline' => 'Safe painless deliveries, high-risk pregnancy management, laparoscopic gynecology, and fertility care.',
                'overview' => 'Designed around privacy, warmth, and fetal safety, our Maternity & Gynecology department supports expectant mothers through antenatal screening, fetal monitoring, normal and cesarean births, PCOS/menopause clinics, and scarless gynecological laparoscopy.',
                'conditions' => [
                    'Routine & High-Risk Pregnancy (GDM, Pre-eclampsia)',
                    'Uterine Fibroids, Ovarian Cysts & Endometriosis',
                    'PCOS, Menstrual Disorders & Hormonal Health',
                    'Infertility Workup & Pre-Conception Counseling',
                    'Cervical & Breast Preventive Screening',
                ],
                'procedures' => [
                    'Normal Birthing, Epidural & LSCS Delivery',
                    'Total Laparoscopic Hysterectomy (TLH) & Myomectomy',
                    'Diagnostic & Operative Hysteroscopy',
                    'Continuous Cardiotocography (CTG) Fetal Monitoring',
                    'Colposcopy & Pap Smear Screening',
                ],
                'technology' => [
                    'Dedicated Labor, Delivery & Recovery Suites',
                    'Fetal Doppler & 3D/4D Ultrasound Support',
                    'Immediate Neonatal Resuscitation Backup',
                ],
            ],
            [
                'slug' => 'pediatrics-neonatology',
                'code' => 'DEPT-006',
                'name' => 'Pediatrics & Neonatology',
                'short' => 'Pediatrics',
                'category' => 'Mother & Child',
                'icon' => 'sparkles',
                'floor' => '2nd Floor · Child Care & NICU Wing',
                'tagline' => '24*7 newborn intensive care, childhood immunization, growth tracking, and pediatric emergencies.',
                'overview' => 'From premature newborn stabilization to adolescent wellness, our pediatricians and neonatologists provide gentle, family-centered care supported by neonatal warmers, phototherapy, pediatric emergency bays, and complete IAP immunization schedules.',
                'conditions' => [
                    'Preterm Birth, Neonatal Jaundice & Respiratory Distress',
                    'Acute Childhood Fevers, Dengue & Respiratory Infections',
                    'Pediatric Asthma, Allergies & Wheezing',
                    'Nutritional, Growth & Developmental Milestones',
                    'Pediatric Gastrointestinal & Urinary Conditions',
                ],
                'procedures' => [
                    'NICU Phototherapy, CPAP & Warmer Care',
                    'Complete IAP Childhood Vaccination Program',
                    'Newborn Metabolic & Hearing Screening',
                    'Nebulization & Pediatric Acute Care',
                    'Adolescent Growth & Nutrition Counseling',
                ],
                'technology' => [
                    'Neonatal Intensive Care Incubators & Phototherapy',
                    'Pediatric Multi-Parameter Monitors',
                    'Child-Friendly Outpatient Suites',
                ],
            ],
            [
                'slug' => 'gastroenterology',
                'code' => 'DEPT-007',
                'name' => 'Medical & Surgical Gastroenterology',
                'short' => 'Gastroenterology',
                'category' => 'Surgical Excellence',
                'icon' => 'stethoscope',
                'floor' => '1st Floor · Digestive & Hepatobiliary Unit',
                'tagline' => 'Endoscopic diagnostics, liver and pancreatic care, gallbladder laparoscopy, and laser proctology.',
                'overview' => 'Combining medical hepatology/gastroenterology with advanced laparoscopic GI surgery, we treat acid-peptic disorders, fatty liver, pancreatitis, gallstones, hernias, appendicitis, and anorectal conditions with rapid recovery.',
                'conditions' => [
                    'Gallbladder Stones (Cholelithiasis) & Appendicitis',
                    'GERD, Peptic Ulcer Disease & IBD',
                    'Fatty Liver, Hepatitis & Cirrhosis',
                    'Acute & Chronic Pancreatitis',
                    'Piles (Hemorrhoids), Fissure & Fistula',
                ],
                'procedures' => [
                    'Diagnostic & Therapeutic Upper GI Endoscopy / Colonoscopy',
                    'Laparoscopic Cholecystectomy & Appendectomy',
                    'Laser Hemorrhoidoplasty & Fistula Surgery',
                    'Complex Inguinal & Ventral Hernia Mesh Repair',
                    'Liver Function & Fibrosis Management',
                ],
                'technology' => [
                    'HD Video Endoscopy System',
                    '4K/HD Laparoscopic Surgical Tower',
                    'Laser Proctology Suite',
                ],
            ],
            [
                'slug' => 'oncology',
                'code' => 'DEPT-008',
                'name' => 'Medical & Surgical Oncology',
                'short' => 'Oncology',
                'category' => 'Super-Specialty',
                'icon' => 'shield-plus',
                'floor' => '3rd Floor · Comprehensive Oncology Care',
                'tagline' => 'Early cancer detection, organ-preserving onco-surgery, day-care chemotherapy, and palliative support.',
                'overview' => 'Our multidisciplinary oncology service provides structured, evidence-driven cancer screening, biopsy diagnostics, curative organ-conserving surgical resections, targeted therapy/chemotherapy day-care, and supportive pain management.',
                'conditions' => [
                    'Breast, Cervical & Ovarian Cancers',
                    'Head, Neck & Oral Malignancies',
                    'Gastrointestinal & Colorectal Tumors',
                    'Urological & Prostate Cancers',
                    'Preventive Cancer Screening & Lump Evaluation',
                ],
                'procedures' => [
                    'Image-Guided Core Biopsy & FNAC Cytology',
                    'Breast-Conserving & Radical Onco-Surgeries',
                    'Day-Care Chemotherapy & Targeted Immunotherapy',
                    'Chemoport Insertion & Supportive Care',
                    'Multidisciplinary Tumor Board Planning',
                ],
                'technology' => [
                    'Dedicated Isolation & Day-Care Infusion Bays',
                    'CT Staging & Histopathology Tie-Ups',
                    'Laminar-Flow Surgical Suites',
                ],
            ],
            [
                'slug' => 'general-laparoscopic-surgery',
                'code' => 'DEPT-009',
                'name' => 'General & Laparoscopic Surgery',
                'short' => 'Laparoscopic Surgery',
                'category' => 'Surgical Excellence',
                'icon' => 'scissors',
                'floor' => '1st Floor · Minimal Access Surgery',
                'tagline' => 'Keyhole surgeries with minimal incisions, reduced post-op pain, and faster return home.',
                'overview' => 'Our Minimal Access & General Surgery team handles elective day-care procedures and 24*7 acute surgical emergencies—including gallbladder, appendix, hernia, thyroid, breast, diabetic foot, and abdominal trauma surgeries.',
                'conditions' => [
                    'Inguinal, Umbilical & Incisional Hernias',
                    'Acute Appendicitis & Cholecystitis',
                    'Thyroid Nodules & Benign Breast Swellings',
                    'Diabetic Foot Ulcers, Abscesses & Varicose Veins',
                    'Acute Abdominal Surgical Emergencies',
                ],
                'procedures' => [
                    '3D/HD Laparoscopic Hernia & Gallbladder Surgery',
                    'Thyroidectomy & Breast Lumpectomy',
                    'Diabetic Foot Debridement & Limb Salvage',
                    'Emergency Laparotomy & Trauma Surgery',
                    'Day-Care Minor Surgical Procedures',
                ],
                'technology' => [
                    'Harmonic / Vessel-Sealing Energy Devices',
                    'HEPA Laminar-Flow Modular OTs',
                    'Structured WHO Pre-Op & Post-Op Recovery',
                ],
            ],
            [
                'slug' => 'plastic-cosmetic-surgery',
                'code' => 'DEPT-010',
                'name' => 'Cosmetic, Plastic & Reconstructive Surgery',
                'short' => 'Plastic Surgery',
                'category' => 'Surgical Excellence',
                'icon' => 'wand-sparkles',
                'floor' => '3rd Floor · Reconstructive & Aesthetic Wing',
                'tagline' => 'Microvascular trauma reconstruction, burn & scar revision, hand surgery, and refined aesthetic procedures.',
                'overview' => 'Blending reconstructive precision with aesthetic artistry, our Plastic & Reconstructive surgeons restore form and function following trauma, burns, diabetic wounds, and congenital defects while offering safe, confidential cosmetic enhancements.',
                'conditions' => [
                    'Maxillofacial & Hand Tendon/Nerve Trauma',
                    'Post-Burn Contractures & Keloid Scars',
                    'Non-Healing Complex Wounds & Tissue Defects',
                    'Gynecomastia & Body Contouring Concerns',
                    'Facial Aesthetic & Rhinoplasty Consultations',
                ],
                'procedures' => [
                    'Microvascular Flap & Skin Grafting Reconstruction',
                    'Hand, Tendon & Peripheral Nerve Repair',
                    'Scar Revision & Post-Burn Release',
                    'Body Contouring, Liposuction & Gynecomastia Correction',
                    'Facial Trauma & Aesthetic Surgery',
                ],
                'technology' => [
                    'Microsurgical Loupes & Fine Instrumentation',
                    'Negative-Pressure Wound Therapy (VAC)',
                    'Private Aesthetic Consultation Suites',
                ],
            ],
            [
                'slug' => 'pulmonology-critical-care',
                'code' => 'DEPT-011',
                'name' => 'Pulmonology & Critical Care Medicine',
                'short' => 'Pulmonology & ICU',
                'category' => 'Critical Care',
                'icon' => 'wind',
                'floor' => 'Ground & 1st Floor · Respiratory & ICU Complex',
                'tagline' => 'Advanced respiratory diagnostics, asthma/COPD clinics, sleep medicine, and 24*7 intensivist-led ICU.',
                'overview' => 'Managing both chronic airway diseases and life-threatening multi-organ emergencies, our pulmonologists and intensivists oversee spirometry, bronchoscopy, non-invasive BiPAP/CPAP support, mechanical ventilation, and sepsis care.',
                'conditions' => [
                    'Bronchial Asthma, COPD & Chronic Cough',
                    'Severe Pneumonia, ARDS & Respiratory Failure',
                    'Pleural Effusion, Tuberculosis & ILD',
                    'Obstructive Sleep Apnea & Snoring',
                    'Sepsis & Multi-Organ Critical Illness',
                ],
                'procedures' => [
                    'Pulmonary Function Testing (Spirometry)',
                    'Diagnostic Bronchoscopy & Thoracentesis',
                    'Invasive & Non-Invasive (BiPAP/HFNC) Ventilation',
                    'Sleep Apnea Screening & Titration',
                    '24*7 Intensivist-Supervised ICU Care',
                ],
                'technology' => [
                    'Advanced ICU Ventilators & ABG Analyzers',
                    'Negative-Pressure Respiratory Isolation Beds',
                    'Centralized Multi-Bed Telemetry',
                ],
            ],
            [
                'slug' => 'ent',
                'code' => 'DEPT-012',
                'name' => 'ENT (Ear, Nose & Throat)',
                'short' => 'ENT',
                'category' => 'Clinical Specialty',
                'icon' => 'ear',
                'floor' => 'Ground Floor · ENT & Vertigo Clinic',
                'tagline' => 'Endoscopic sinus surgery, microscopic ear microsurgery, voice care, vertigo, and pediatric ENT.',
                'overview' => 'Equipped with nasal/laryngeal endoscopes and operating microscopes, our ENT unit diagnoses and treats sinusitis, deviated nasal septum, hearing loss, ear drum perforations, tonsillitis, adenoids, and balance disorders.',
                'conditions' => [
                    'Chronic Sinusitis, Nasal Polyps & DNS',
                    'Ear Infections (CSOM), Hearing Loss & Tinnitus',
                    'Tonsillitis, Adenoid Hypertrophy & Snoring',
                    'Vertigo, Dizziness & Balance Disorders',
                    'Hoarseness, Vocal Cord Nodules & Foreign Bodies',
                ],
                'procedures' => [
                    'Functional Endoscopic Sinus Surgery (FESS) & Septoplasty',
                    'Microscopic Tympanoplasty & Mastoidectomy',
                    'Coblation Tonsillectomy & Adenoidectomy',
                    'Diagnostic Nasal & Video Laryngoscopy',
                    'Foreign Body Removal & Epistaxis Control',
                ],
                'technology' => [
                    'HD Sinus Endoscopy System',
                    'ENT Operating Microscope',
                    'Audiometry & Vertigo Evaluation Support',
                ],
            ],
            [
                'slug' => 'dermatology',
                'code' => 'DEPT-013',
                'name' => 'Dermatology & Cosmetology',
                'short' => 'Dermatology',
                'category' => 'Clinical Specialty',
                'icon' => 'sun',
                'floor' => '1st Floor · Skin, Hair & Clinical Aesthetics',
                'tagline' => 'Medical dermatology, pediatric skin care, trichology, allergy management, and dermato-procedures.',
                'overview' => 'Our board-certified dermatologists offer evidence-based medical treatment for chronic skin, hair, and nail conditions alongside safe clinical procedures for acne scars, pigmentation, warts, and skin rejuvenation.',
                'conditions' => [
                    'Acne, Rosacea & Post-Acne Scarring',
                    'Eczema, Psoriasis, Vitiligo & Urticaria',
                    'Fungal, Viral & Pediatric Skin Infections',
                    'Hair Fall, Alopecia & Scalp Disorders',
                    'Pigmentation, Warts, Skin Tags & Moles',
                ],
                'procedures' => [
                    'Dermatoscopy & Skin Biopsy',
                    'Radiofrequency Removal of Warts & Skin Tags',
                    'Medical Peels & Acne Scar Microneedling',
                    'PRP Therapy for Hair Restoration',
                    'Intralesional Keloid & Alopecia Therapy',
                ],
                'technology' => [
                    'Digital Dermatoscope',
                    'Radiofrequency Electrosurgical Unit',
                    'Sterile Dermato-Procedure Suite',
                ],
            ],
            [
                'slug' => 'internal-medicine-diabetology',
                'code' => 'DEPT-014',
                'name' => 'Internal Medicine, Diabetology & Preventive Wellness',
                'short' => 'Internal Medicine',
                'category' => 'Primary & Preventive',
                'icon' => 'clipboard-plus',
                'floor' => 'Ground Floor · OPD Wing A',
                'tagline' => 'Holistic adult medicine, diabetes reversal & foot clinics, thyroid care, infectious diseases, and wellness.',
                'overview' => 'Serving as the clinical anchor for complex multi-system diagnoses, chronic lifestyle diseases, acute fevers, geriatric medicine, and preventive care across both Nagarabhavi and Basaveshwaranagar.',
                'conditions' => [
                    'Type 1, Type 2 & Gestational Diabetes Mellitus',
                    'Hypertension, Thyroid & Metabolic Syndrome',
                    'Dengue, Malaria, Typhoid & Viral Fevers',
                    'Anemia, Nutritional Deficiencies & Fatigue',
                    'Geriatric Multi-Morbidity Management',
                ],
                'procedures' => [
                    'Comprehensive Diabetic Neuropathy & Retinopathy Screening',
                    'Continuous Glucose Monitoring (CGM) Titration',
                    'Adult Vaccination (Flu, Pneumococcal, Shingles)',
                    'Preventive Cardiometabolic Screening',
                    'Pre-Operative Medical Fitness Evaluation',
                ],
                'technology' => [
                    'Automated HbA1c & Biochemistry LIS',
                    'Point-of-Care Vitals & ECG Integration',
                    'AI-Assisted Clinical Decision Support (GM_HMS)',
                ],
            ],
            [
                'slug' => 'dentistry-maxillofacial',
                'code' => 'DEPT-015',
                'name' => 'Dentistry & Maxillofacial Surgery',
                'short' => 'Dentistry & Maxillofacial',
                'category' => 'Surgical Excellence',
                'icon' => 'sparkles',
                'floor' => 'Ground Floor · Dental & Facial Trauma Suite',
                'tagline' => 'Facial fracture reconstruction, wisdom tooth surgery, root canal endodontics, and hospital-grade sterile dental care.',
                'overview' => 'Listed among GM Hospitals core clinical specialities, our Dentistry & Maxillofacial unit combines sterile hospital-grade dental chairs with full operation theatre backup for complex jaw fractures, impacted wisdom teeth, cysts, and medically compromised patients.',
                'conditions' => [
                    'Maxillofacial & Mandibular Road-Traffic Fractures',
                    'Impacted Wisdom Teeth & Odontogenic Infections',
                    'Severe Toothache, Pulpitis & Periapical Abscesses',
                    'Temporomandibular Joint (TMJ) Pain & Jaw Locking',
                    'Dental Care for Diabetic, Cardiac & Anticoagulated Patients',
                ],
                'procedures' => [
                    'Open Reduction & Internal Fixation (ORIF) of Facial Fractures',
                    'Surgical Disimpaction of Third Molars',
                    'Single-Sitting Rotary Endodontics (Root Canal)',
                    'Dental Implants, Crowns & Prosthetic Rehabilitation',
                    'Incision, Drainage & Jaw Cyst Enucleation',
                ],
                'technology' => [
                    'Digital Dental Radiography & CT Facial 3D Reconstruction',
                    'Autoclave Class-B Sterilization Protocol',
                    'General Anesthesia Modular OT Backup',
                ],
            ],
            [
                'slug' => 'physiotherapy-rehabilitation',
                'code' => 'DEPT-016',
                'name' => 'Physiotherapy, Rehabilitation & Clinical Nutrition',
                'short' => 'Physiotherapy & Dietetics',
                'category' => 'Primary & Preventive',
                'icon' => 'heart-handshake',
                'floor' => 'Ground Floor · Rehab & Therapeutic Dietetics Wing',
                'tagline' => 'Post-operative joint mobility, neuro-stroke recovery, sports injury rehab, and individualized medical nutrition.',
                'overview' => 'Recovery continues well beyond surgery. Our physiotherapists and clinical dietitians work alongside orthopedic, neuro, cardiac, and critical care consultants to accelerate safe ambulation, pain relief, and therapeutic diet planning.',
                'conditions' => [
                    'Post-Total Knee / Hip Replacement Stiffness & Gait Retraining',
                    'Post-Stroke Hemiplegia, Bell’s Palsy & Balance Rehab',
                    'Frozen Shoulder, Sciatica, Cervical & Lumbar Spondylosis',
                    'Sports Ligament (ACL / Rotator Cuff) Post-Op Recovery',
                    'Diabetic, Renal, Cardiac & Post-Surgical Therapeutic Nutrition',
                ],
                'procedures' => [
                    'Early Bedside Inpatient & ICU Chest / Limb Mobilization',
                    'Electrotherapy (IFT, Ultrasound, TENS) & Manual Therapy',
                    'Structured Arthroplasty & Spine Strengthening Protocols',
                    'Neuro-Developmental & Balance Rehabilitation',
                    'Customized Diabetic, Renal & Bariatric Diet Charts',
                ],
                'technology' => [
                    'Continuous Passive Motion (CPM) Joint Rehab Units',
                    'Multi-Modality Pain & Electrotherapy Station',
                    'Inpatient Therapeutic Kitchen & Dietetic Counseling',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function goldenHourProtocols(): array
    {
        return [
            [
                'id' => 'cardiac-golden-hour',
                'badge' => 'CODE STEMI · < 60 MIN',
                'title' => 'Acute Coronary & Cardiac Triage',
                'icon' => 'heart-pulse',
                'signs' => [
                    'Central chest pressure, squeezing, fullness, or burning lasting over 10 minutes',
                    'Pain radiating to the left arm, shoulder, neck, jaw, or upper back',
                    'Sudden breathlessness, cold clammy sweat, or unexplained dizziness',
                ],
                'immediate_action' => 'Sit upright and call our 24*7 Emergency Desk immediately for STAT ECG, Troponin-I, and Coronary ICU stabilization.',
                'specialty_slug' => 'cardiology',
            ],
            [
                'id' => 'stroke-be-fast',
                'badge' => 'CODE STROKE · BE-FAST',
                'title' => 'Acute Neuro & Stroke Protocol',
                'icon' => 'brain',
                'signs' => [
                    'Balance loss or sudden unsteadiness & blurred/double Eye vision',
                    'Facial drooping on one side when smiling & Arm weakness/numbness',
                    'Slurred, confused Speech — note the exact Time symptoms started',
                ],
                'immediate_action' => 'Note exact symptom onset time. Avoid oral food/tablets and bring the patient immediately to our 24*7 CT & Neuro Emergency unit.',
                'specialty_slug' => 'neurology-neurosurgery',
            ],
            [
                'id' => 'trauma-acute-care',
                'badge' => 'LEVEL-1 TRIAGE · 24*7 STAT',
                'title' => 'Polytrauma, Fractures & Acute Care',
                'icon' => 'ambulance',
                'signs' => [
                    'Road traffic accidents, head injury, loss of consciousness, or heavy bleeding',
                    'Limb deformity, suspected fracture, or deep lacerations/burns',
                    'Sudden severe abdominal pain, high-grade fever with chills, or acute breathlessness',
                ],
                'immediate_action' => 'Stabilize neck/spine, apply firm pressure to bleeding, and proceed directly to our 24*7 Casualty, CT, and Modular OT wing.',
                'specialty_slug' => 'orthopedics',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function admissionPrepGuides(): array
    {
        return [
            [
                'icon' => 'microscope',
                'title' => 'Diagnostic & Scan Preparation',
                'items' => [
                    'Fasting Lipid Profile & Fasting Glucose require 10–12 hours of overnight water-only fasting.',
                    'Abdominal & Pelvic Ultrasound (USG) requires a comfortably full urinary bladder.',
                    'Remove metallic jewelry/hairpins prior to X-Ray or 24*7 Multi-Slice CT imaging.',
                    'Carry previous blood reports or films for accurate clinical comparison.',
                ],
            ],
            [
                'icon' => 'scissors',
                'title' => 'Planned Surgery & Day-Care Guide',
                'items' => [
                    'Complete Pre-Anesthesia Checkup (PAC) and physician fitness clearance prior to admission.',
                    'Follow strict NPO (nil-by-mouth) fasting hours as advised by your anesthetist.',
                    'Inform your surgeon in advance if you take blood thinners (Aspirin/Clopidogrel), insulin, or thyroid tablets.',
                    'One adult family attendant is required during surgical consent and PACU recovery.',
                ],
            ],
            [
                'icon' => 'shield-check',
                'title' => 'Cashless Insurance & Second Opinion',
                'items' => [
                    'Submit TPA E-Card, policy copy & Aadhaar ID 48 hours before planned surgery for smooth pre-authorization.',
                    'Emergency cashless intimation is initiated within 4 hours of casualty admission.',
                    'Seeking clarity before surgery? Bring existing MRI/CT/angiogram reports for an objective Senior Specialist Second Opinion.',
                    'Itemized interim and final bills are explained transparently before discharge.',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function symptomNavigator(): array
    {
        return [
            [
                'id' => 'chest',
                'label' => 'Chest Pain, BP or Palpitations',
                'specialty_slug' => 'cardiology',
                'urgency' => 'Immediate Evaluation Advised',
                'hint' => 'Consult Cardiology (or visit 24*7 Emergency immediately for acute chest heaviness).',
            ],
            [
                'id' => 'joints',
                'label' => 'Joint Pain, Fracture or Backache',
                'specialty_slug' => 'orthopedics',
                'urgency' => 'Scheduled OPD / Trauma Unit',
                'hint' => 'Orthopedics & Joint Care handles arthritis, sports injuries, spine pain, and fractures.',
            ],
            [
                'id' => 'neuro',
                'label' => 'Headache, Dizziness, Stroke or Numbness',
                'specialty_slug' => 'neurology-neurosurgery',
                'urgency' => 'Priority Neuro Assessment',
                'hint' => 'Neurosciences manages migraines, neuropathy, seizures, and 24*7 stroke care.',
            ],
            [
                'id' => 'renal',
                'label' => 'Kidney Stone, Urinary or Prostate Issue',
                'specialty_slug' => 'nephrology-urology',
                'urgency' => 'Specialist OPD & Laser Unit',
                'hint' => 'Nephrology & Urology offers painless laser stone removal, prostate care, and dialysis.',
            ],
            [
                'id' => 'womens',
                'label' => "Pregnancy, PCOS or Women's Health",
                'specialty_slug' => 'obstetrics-gynecology',
                'urgency' => 'Maternity & OBG Clinic',
                'hint' => "Dedicated women's wing for antenatal care, painless delivery, and laparoscopy.",
            ],
            [
                'id' => 'child',
                'label' => 'Child Fever, Cough or Vaccination',
                'specialty_slug' => 'pediatrics-neonatology',
                'urgency' => 'Pediatrics & NICU',
                'hint' => 'Gentle newborn, immunization, and acute pediatric care round the clock.',
            ],
            [
                'id' => 'stomach',
                'label' => 'Acidity, Abdominal Pain or Gallstones',
                'specialty_slug' => 'gastroenterology',
                'urgency' => 'Digestive & Laparoscopic Unit',
                'hint' => 'Endoscopy, liver care, laser piles treatment, and keyhole gallbladder surgery.',
            ],
            [
                'id' => 'fever',
                'label' => 'Fever, Diabetes, Thyroid or General Care',
                'specialty_slug' => 'internal-medicine-diabetology',
                'urgency' => 'Daily OPD & Wellness',
                'hint' => 'Internal Medicine & Diabetology coordinates complete multi-system diagnosis.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function facilities(): array
    {
        return [
            [
                'id' => 'emergency-trauma',
                'title' => '24*7 Emergency, Trauma & Casualty',
                'badge' => 'Round-the-Clock · Zero Wait Triage',
                'icon' => 'ambulance',
                'summary' => 'Ground-floor resuscitation bays staffed 24*7 by emergency physicians, trauma nurses, and on-call surgical teams.',
                'highlights' => [
                    'Golden-hour stroke, cardiac & polytrauma protocols',
                    'Crash-cart, defibrillator & bedside multipara monitors',
                    'GPS-equipped ALS ambulance coordination & 108/112 link',
                    'Direct elevator access to CT, ICU, and Operation Theatres',
                ],
                'image' => '/assets/images/gm-interior.jpg',
            ],
            [
                'id' => 'icu-critical-care',
                'title' => 'Advanced Intensive Care Unit (ICU) & Isolation',
                'badge' => 'Intensivist Supervised · 1:1 Nursing',
                'icon' => 'heart-pulse',
                'summary' => 'Medical, surgical, and neuro-cardiac ICU beds with ventilators, central telemetry, and HEPA isolation bays.',
                'highlights' => [
                    'Multi-parameter hemodynamic & SpO2 central telemetry',
                    'Dedicated isolation suites for immunocompromised/infectious care',
                    'Bedside hemodialysis, ABG, portable X-ray & 2D Echo',
                    'Digital MAR & hourly K-Sheet vitals charted in GM_HMS',
                ],
                'image' => '/assets/images/facility-icu.jpg',
            ],
            [
                'id' => 'laminar-flow-ot',
                'title' => 'Modular Laminar-Flow Operation Theatres',
                'badge' => 'HEPA Sterile Airflow · WHO Safety Protocol',
                'icon' => 'shield-check',
                'summary' => 'Positive-pressure Class-100 HEPA surgical suites engineered for sterile joint, neuro, and laparoscopic procedures.',
                'highlights' => [
                    'Unidirectional HEPA laminar airflow & seamless antibacterial surfaces',
                    'HD laparoscopic towers, Holmium laser & C-arm fluoroscopy',
                    'Mandatory digital WHO Pre-Op & Surgical Safety Checklists',
                    'Dedicated Post-Anesthesia Care Unit (PACU) recovery bays',
                ],
                'image' => '/assets/images/facility-ot.jpg',
            ],
            [
                'id' => 'diagnostics-radiology',
                'title' => '24*7 Radiology & Diagnostic Imaging',
                'badge' => 'CT · Digital X-Ray · USG · 2D Echo',
                'icon' => 'scan-line',
                'summary' => '24*7 diagnostic imaging wing integrated with HL7/RIS workflows for rapid CT, X-Ray, and Echo reporting.',
                'highlights' => [
                    '24*7 Multi-Slice Spiral CT Scanner (Brain, Chest, Abdomen, Trauma)',
                    'High-frequency Digital Radiography (X-Ray) with instant PACS viewing',
                    'High-resolution Color Doppler, Abdominal & Obstetric Ultrasonography',
                    '12-Lead ECG, Treadmill Stress Test (TMT) & 2D Echocardiography',
                ],
                'image' => '/assets/images/facility-radiology.jpg',
            ],
            [
                'id' => 'pathology-laboratory',
                'title' => '24*7 Automated Clinical Pathology Laboratory',
                'badge' => 'LIS Integrated · Rapid Turnaround',
                'icon' => 'microscope',
                'summary' => 'Automated biochemistry, hematology, and microbiology lab with barcode tracking and EMR report sync.',
                'highlights' => [
                    'Automated hematology, biochemistry, hormone & cardiac marker analyzers',
                    'Automated critical-value alert notifications to treating doctors',
                    'Age- and gender-calibrated reference range validation',
                    'Verified printed & digital LIS reports coordinated at Diagnostics Desk',
                ],
                'image' => '/assets/images/facility-lab.jpg',
            ],
            [
                'id' => 'pharmacy-support',
                'title' => '24*7 In-House Pharmacy & Patient Support',
                'badge' => 'Cold-Chain Verified · 24 Hours',
                'icon' => 'pill',
                'summary' => "24*7 licensed pharmacy synced with doctors' e-prescriptions under strict cold-chain and FIFO batch control.",
                'highlights' => [
                    'Direct e-prescription sync eliminating transcription errors',
                    'Strict cold-chain storage for vaccines, insulin & biologics',
                    'Physiotherapy & rehabilitation center for post-op recovery',
                    'Wheelchair accessibility, stretcher lifts & visitor parking',
                ],
                'image' => '/assets/images/gm-interior.jpg',
            ],
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function tpaPartners(): array
    {
        return [
            'Star Health & Allied Insurance',
            'HDFC ERGO Health Insurance',
            'ICICI Lombard General Insurance',
            'Niva Bupa Health Insurance',
            'Care Health Insurance',
            'Medi Assist TPA',
            'Vidal Health TPA',
            'FHPL (Family Health Plan TPA)',
            'Paramount Health Services TPA',
            'New India Assurance',
            'United India Insurance',
            'Oriental Insurance',
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function testimonials(): array
    {
        return [
            [
                'name' => 'Raghavendra Rao K.',
                'location' => 'Nagarabhavi 2nd Stage',
                'specialty' => 'Orthopedics & Joint Care',
                'quote' => 'Total knee replacement at Nagarabhavi was seamless—sterile surgical care, clear billing, and assisted walking within three days.',
            ],
            [
                'name' => 'Sowmya & Karthik N.',
                'location' => 'Basaveshwaranagar',
                'specialty' => 'Obstetrics & Maternity',
                'quote' => 'Antenatal scans, delivery, and follow-up lab coordination were handled with structured clinical oversight and zero confusion.',
            ],
            [
                'name' => 'Prakash Murthy S.',
                'location' => 'Vijayanagar, West Bengaluru',
                'specialty' => 'Nephrology & Laser Urology',
                'quote' => 'Admitted via 24*7 emergency—CT scan completed in 20 minutes, cashless TPA approved, and laser stone procedure done smoothly.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function faqs(): array
    {
        return [
            [
                'q' => 'How do I book an appointment at Nagarabhavi or Basaveshwaranagar?',
                'a' => 'Use the Global Branch Switcher at the top of the website or select your preferred campus in the Book Appointment wizard. Choose your specialty or consultant, pick a verified real-time time slot, and receive an instant APT Booking ID and OPD Queue Token.',
            ],
            [
                'q' => 'Are Emergency, CT Scan, Laboratory, and Pharmacy open 24*7?',
                'a' => 'Yes. Emergency & Trauma Care, ICU, Pathology Laboratory, Radiology/CT Diagnostics, and our In-House Pharmacy operate 24 hours a day, 365 days a year.',
            ],
            [
                'q' => 'Does GM Hospitals support cashless health insurance and TPAs?',
                'a' => 'Yes. GM Hospitals partners with leading insurers and Third-Party Administrators (Medi Assist, Vidal Health, Star Health, HDFC ERGO, ICICI Lombard, FHPL, and more). Bring your insurance/TPA card, policy copy, and Aadhaar/Government ID to our Insurance Desk.',
            ],
            [
                'q' => 'How can I track my OPD queue token on the day of my appointment?',
                'a' => 'Visit the Patient Guide page and open the Live OPD Token Tracker. Enter your Appointment ID (APT-YYYYMMDD-NNNN) along with the last 4 digits of your registered mobile number to see the currently consulting token in real time.',
            ],
            [
                'q' => 'Can I book appointments for multiple family members under one mobile number?',
                'a' => 'Yes. Matching GM_HMS policy, up to 5 family members can be registered under one 10-digit mobile number and selected in a single click inside the Appointment Booking Wizard.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function fallbackDoctors(): array
    {
        return [
            [
                'doctor_id' => 'DOC-1001',
                'full_name' => 'Dr. Gajendra K.',
                'qualification' => 'MBBS, MS (Orthopedics), Fellowship in Arthroplasty',
                'specialization' => 'Orthopedics & Joint Care',
                'department' => 'Orthopedics & Joint Care',
                'designation' => 'Senior Consultant Orthopedic & Joint Replacement Surgeon',
                'experience_years' => 16,
                'consultation_fee' => 600,
                'room_number' => 'OPD-102',
                'available_days' => 'Mon,Tue,Wed,Thu,Fri,Sat',
                'in_time' => '09:30:00',
                'out_time' => '17:30:00',
                'availability' => 'Available',
                'emergency_available' => 'Yes',
                'branch' => 'both',
            ],
            [
                'doctor_id' => 'DOC-1002',
                'full_name' => 'Dr. Madhusudhan V. L.',
                'qualification' => 'MBBS, MS (General Surgery), FMAS, FIAGES',
                'specialization' => 'General & Laparoscopic Surgery',
                'department' => 'General & Laparoscopic Surgery',
                'designation' => 'Senior Consultant Minimal Access & General Surgeon',
                'experience_years' => 18,
                'consultation_fee' => 600,
                'room_number' => 'OPD-104',
                'available_days' => 'Mon,Tue,Wed,Thu,Fri,Sat',
                'in_time' => '10:00:00',
                'out_time' => '18:30:00',
                'availability' => 'Available',
                'emergency_available' => 'Yes',
                'branch' => 'nagarabhavi',
            ],
            [
                'doctor_id' => 'DOC-1003',
                'full_name' => 'Dr. Chandrashekar R.',
                'qualification' => 'MBBS, MS, MCh (Urology)',
                'specialization' => 'Nephrology & Urology',
                'department' => 'Nephrology & Urology',
                'designation' => 'Lead Consultant Urologist & Laser Endo-Surgeon',
                'experience_years' => 15,
                'consultation_fee' => 700,
                'room_number' => 'OPD-108',
                'available_days' => 'Mon,Wed,Fri,Sat',
                'in_time' => '11:00:00',
                'out_time' => '16:30:00',
                'availability' => 'Available',
                'emergency_available' => 'Yes',
                'branch' => 'both',
            ],
            [
                'doctor_id' => 'DOC-1004',
                'full_name' => 'Dr. Manjunath M.',
                'qualification' => 'MBBS, MD (Internal Medicine), Fellowship in Diabetology',
                'specialization' => 'Internal Medicine & Diabetology',
                'department' => 'Internal Medicine & Diabetology',
                'designation' => 'Senior Consultant Physician & Diabetologist',
                'experience_years' => 14,
                'consultation_fee' => 500,
                'room_number' => 'OPD-101',
                'available_days' => 'Mon,Tue,Wed,Thu,Fri,Sat',
                'in_time' => '09:00:00',
                'out_time' => '19:00:00',
                'availability' => 'Available',
                'emergency_available' => 'Yes',
                'branch' => 'both',
            ],
            [
                'doctor_id' => 'DOC-1005',
                'full_name' => 'Dr. Ananya Deshpande',
                'qualification' => 'MBBS, MS (OBG), DNB, Fellowship in High-Risk Obstetrics',
                'specialization' => 'Obstetrics & Gynecology',
                'department' => 'Obstetrics & Gynecology',
                'designation' => 'Senior Consultant Obstetrician & Laparoscopic Gynecologist',
                'experience_years' => 13,
                'consultation_fee' => 600,
                'room_number' => 'OPD-201',
                'available_days' => 'Mon,Tue,Wed,Thu,Fri,Sat',
                'in_time' => '09:30:00',
                'out_time' => '17:00:00',
                'availability' => 'Available',
                'emergency_available' => 'Yes',
                'branch' => 'both',
            ],
            [
                'doctor_id' => 'DOC-1006',
                'full_name' => 'Dr. Arvind Hegde',
                'qualification' => 'MBBS, MD, DM (Cardiology)',
                'specialization' => 'Cardiology',
                'department' => 'Cardiology',
                'designation' => 'Senior Interventional & Preventive Cardiologist',
                'experience_years' => 17,
                'consultation_fee' => 750,
                'room_number' => 'OPD-105',
                'available_days' => 'Mon,Tue,Thu,Fri,Sat',
                'in_time' => '10:00:00',
                'out_time' => '16:00:00',
                'availability' => 'Available',
                'emergency_available' => 'Yes',
                'branch' => 'nagarabhavi',
            ],
            [
                'doctor_id' => 'DOC-1007',
                'full_name' => 'Dr. Vikramaditya Kulkarni',
                'qualification' => 'MBBS, MS, MCh (Neurosurgery)',
                'specialization' => 'Neurology & Neurosurgery',
                'department' => 'Neurology & Neurosurgery',
                'designation' => 'Consultant Neurosurgeon & Spine Specialist',
                'experience_years' => 14,
                'consultation_fee' => 800,
                'room_number' => 'OPD-204',
                'available_days' => 'Tue,Thu,Sat',
                'in_time' => '11:30:00',
                'out_time' => '17:30:00',
                'availability' => 'Available',
                'emergency_available' => 'Yes',
                'branch' => 'both',
            ],
            [
                'doctor_id' => 'DOC-1008',
                'full_name' => 'Dr. Kavitha Narayan',
                'qualification' => 'MBBS, MD (Pediatrics), Fellowship in Neonatology',
                'specialization' => 'Pediatrics & Neonatology',
                'department' => 'Pediatrics & Neonatology',
                'designation' => 'Consultant Pediatrician & Neonatologist',
                'experience_years' => 12,
                'consultation_fee' => 550,
                'room_number' => 'OPD-202',
                'available_days' => 'Mon,Tue,Wed,Thu,Fri,Sat',
                'in_time' => '09:00:00',
                'out_time' => '18:00:00',
                'availability' => 'Available',
                'emergency_available' => 'Yes',
                'branch' => 'basaveshwaranagar',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function fallbackDiagnostics(): array
    {
        return [
            [
                'service_id' => 'LAB101',
                'category' => 'LAB',
                'name' => 'Complete Blood Count (CBC + 5-Part Diff)',
                'sample' => 'EDTA Whole Blood',
                'prep' => 'No fasting required',
                'tat' => '2 Hours',
                'price' => 320,
            ],
            [
                'service_id' => 'LAB102',
                'category' => 'LAB',
                'name' => 'Glycosylated Hemoglobin (HbA1c)',
                'sample' => 'EDTA Blood',
                'prep' => 'No fasting required',
                'tat' => '3 Hours',
                'price' => 550,
            ],
            [
                'service_id' => 'LAB103',
                'category' => 'LAB',
                'name' => 'Complete Lipid Profile',
                'sample' => 'Serum',
                'prep' => '10–12 hours overnight fasting',
                'tat' => '4 Hours',
                'price' => 650,
            ],
            [
                'service_id' => 'LAB104',
                'category' => 'LAB',
                'name' => 'Liver Function Test (Complete LFT)',
                'sample' => 'Serum',
                'prep' => 'Morning sample preferred',
                'tat' => '4 Hours',
                'price' => 700,
            ],
            [
                'service_id' => 'LAB105',
                'category' => 'LAB',
                'name' => 'Renal / Kidney Function Test (RFT)',
                'sample' => 'Serum',
                'prep' => 'No special preparation',
                'tat' => '3 Hours',
                'price' => 650,
            ],
            [
                'service_id' => 'LAB106',
                'category' => 'LAB',
                'name' => 'Thyroid Profile Total (T3, T4, TSH)',
                'sample' => 'Serum',
                'prep' => 'Early morning sample preferred',
                'tat' => '5 Hours',
                'price' => 600,
            ],
            [
                'service_id' => 'LAB107',
                'category' => 'LAB',
                'name' => 'Vitamin D (25-OH) & Vitamin B12 Combo',
                'sample' => 'Serum',
                'prep' => 'No fasting required',
                'tat' => '6 Hours',
                'price' => 1450,
            ],
            [
                'service_id' => 'LAB108',
                'category' => 'LAB',
                'name' => 'High-Sensitivity Troponin-I (STAT)',
                'sample' => 'Heparin/Serum',
                'prep' => 'Immediate STAT emergency processing',
                'tat' => '45 Mins',
                'price' => 1100,
            ],
            [
                'service_id' => 'RDS201',
                'category' => 'RADIOLOGY',
                'name' => 'CT Brain (Plain) — Multi-Slice 24*7',
                'sample' => 'CT Modality',
                'prep' => 'Remove metallic hairpins/jewelry',
                'tat' => '1 Hour',
                'price' => 2400,
            ],
            [
                'service_id' => 'RDS202',
                'category' => 'RADIOLOGY',
                'name' => 'HRCT Thorax / Chest',
                'sample' => 'CT Modality',
                'prep' => 'Breath-hold coaching on table',
                'tat' => '2 Hours',
                'price' => 3600,
            ],
            [
                'service_id' => 'RDS203',
                'category' => 'RADIOLOGY',
                'name' => 'CT KUB (Kidney, Ureter & Bladder Stone)',
                'sample' => 'CT Modality',
                'prep' => 'Well-hydrated bladder recommended',
                'tat' => '90 Mins',
                'price' => 3500,
            ],
            [
                'service_id' => 'RDS204',
                'category' => 'RADIOLOGY',
                'name' => 'Ultrasound Whole Abdomen & Pelvis (USG)',
                'sample' => 'Ultrasound',
                'prep' => '6 hrs fasting + full urinary bladder',
                'tat' => '30 Mins',
                'price' => 1200,
            ],
            [
                'service_id' => 'RDS205',
                'category' => 'RADIOLOGY',
                'name' => '2D Color Doppler Echocardiography',
                'sample' => 'Cardiac Echo',
                'prep' => 'Bring prior ECG / cardiac records',
                'tat' => '30 Mins',
                'price' => 1600,
            ],
            [
                'service_id' => 'RDS206',
                'category' => 'RADIOLOGY',
                'name' => 'Digital X-Ray Chest PA View',
                'sample' => 'Digital DR',
                'prep' => 'Remove chest metallic objects',
                'tat' => '20 Mins',
                'price' => 450,
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function fallbackBeds(): array
    {
        return [
            [
                'room_type' => 'General Ward',
                'total' => 24,
                'available' => 9,
                'features' => 'Clean ventilated bays, nursing call bell, oxygen pipeline, shared sanitized washrooms',
            ],
            [
                'room_type' => 'Semi-Private Twin',
                'total' => 14,
                'available' => 5,
                'features' => 'Privacy partition curtains, attendant couch, climate control, dietary meal service',
            ],
            [
                'room_type' => 'Private Deluxe Room',
                'total' => 12,
                'available' => 4,
                'features' => 'Dedicated private suite, attached restroom, sofa-bed for attendant, priority nursing',
            ],
            [
                'room_type' => 'ICU & Isolation',
                'total' => 10,
                'available' => 3,
                'features' => '1:1 intensivist & ICU nursing, multipara telemetry, ventilator & HEPA isolation bays',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function clinicalStandards(): array
    {
        return [
            ['code' => 'WHO-SSC', 'label' => 'WHO Surgical Safety Checklist'],
            ['code' => 'ISO-CLASS-100', 'label' => 'HEPA Laminar-Flow Modular OTs'],
            ['code' => '24x7 STAT-CT', 'label' => 'Multi-Slice Spiral CT & PACS'],
            ['code' => 'LIS-NABL', 'label' => '24*7 Automated Pathology Lab'],
            ['code' => 'GM_HMS EMR', 'label' => 'Unified Digital Patient Records'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function clinicalTechnologies(): array
    {
        return [
            [
                'code' => 'SYS-OT-100',
                'icon' => 'shield-check',
                'title' => 'HEPA Laminar-Flow OTs',
                'summary' => 'Positive-pressure Class-100 sterile suites for orthopedic, neuro, and minimal access surgery.',
                'specs' => [
                    '0.3-micron HEPA unidirectional airflow',
                    'HD 4K laparoscopic & arthroscopic towers',
                    'Digital C-arm fluoroscopy & Holmium laser',
                ],
            ],
            [
                'code' => 'SYS-RAD-CT',
                'icon' => 'scan-line',
                'title' => 'Spiral CT & Digital PACS',
                'summary' => 'Low-dose multi-slice CT, digital X-Ray, and 2D Echo synced via HL7/RIS imaging consoles.',
                'specs' => [
                    '24*7 acute stroke & polytrauma CT protocols',
                    'Instant digital PACS console viewing',
                    'Bedside portable X-Ray & ICU ultrasound',
                ],
            ],
            [
                'code' => 'SYS-LAB-LIS',
                'icon' => 'microscope',
                'title' => 'Automated STAT Pathology',
                'summary' => 'Barcode-tracked hematology, biochemistry, and cardiac markers with critical-value alerts.',
                'specs' => [
                    '45-minute STAT Troponin-I & ABG turnaround',
                    'Automated LIS sync to consultant EMR',
                    'Strict internal & external QC calibration',
                ],
            ],
            [
                'code' => 'SYS-HMS-EMR',
                'icon' => 'activity',
                'title' => 'GM_HMS Digital Telemetry',
                'summary' => 'Unified multi-campus EMR linking OPD tokens, ICU monitors, and closed-loop eMAR.',
                'specs' => [
                    'Real-time ward & ICU bed telemetry',
                    'Zero-transcription digital e-prescriptions',
                    'Single family UHID across both campuses',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function healthPackages(): array
    {
        return [
            [
                'code' => 'PKG-EXEC-01',
                'badge' => '42 Parameters · 12-Hr Fasting',
                'title' => 'Executive Preventive Health Screening',
                'price_now' => 2499,
                'price_was' => 3800,
                'includes' => [
                    'CBC (5-Part Diff), Fasting Glucose & HbA1c',
                    'Lipid, Liver (LFT) & Renal (RFT) Profiles',
                    'TSH, Urine Routine & 12-Lead Digital ECG',
                    'Chest X-Ray PA & Physician Consultation',
                ],
            ],
            [
                'code' => 'PKG-CARD-02',
                'badge' => 'Cardiac Risk · Same-Day Report',
                'title' => 'Comprehensive Cardiac & Metabolic Panel',
                'price_now' => 3499,
                'price_was' => 5200,
                'includes' => [
                    '2D Doppler Echocardiography & 12-Lead ECG',
                    'Lipid Profile, Apolipoproteins & hs-CRP',
                    'HbA1c, Renal Electrolytes & Thyroid Panel',
                    'Cardiologist Consultation & Risk Review',
                ],
            ],
            [
                'code' => 'PKG-DIAB-03',
                'badge' => 'Endocrine & Renal Care',
                'title' => 'Diabetic & Renal Function Surveillance',
                'price_now' => 1899,
                'price_was' => 2900,
                'includes' => [
                    'Fasting & PP Glucose + HbA1c',
                    'Renal Function (Creatinine, Urea, eGFR)',
                    'Urine Microalbumin & Lipid Panel',
                    'Diabetologist Review & Diet Plan',
                ],
            ],
            [
                'code' => 'PKG-WOM-04',
                'badge' => 'Women Wellness · 35+ Tests',
                'title' => 'Comprehensive Women Preventive Panel',
                'price_now' => 2999,
                'price_was' => 4400,
                'includes' => [
                    'CBC, Ferritin, Calcium, Vit D3 & B12',
                    'Thyroid (T3, T4, TSH), HbA1c & Lipid Panel',
                    'Ultrasound Abdomen & Pelvis (USG)',
                    'OBG Specialist Consultation',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function galleryItems(): array
    {
        return [
            [
                'id' => 'gal-campus',
                'category' => 'Campus & ER',
                'tag' => '24*7 Casualty',
                'title' => 'GM Hospitals Flagship Campus',
                'caption' => 'Nagarabhavi main campus with dedicated 24*7 ambulance bay and ground-floor triage.',
                'image' => '/assets/images/gm-interior.jpg',
            ],
            [
                'id' => 'gal-opd',
                'category' => 'Campus & ER',
                'tag' => 'Smart OPD',
                'title' => 'Digital OPD Reception & Token Lobby',
                'caption' => 'Self-check-in kiosks, live queue telemetry screens, and streamlined outpatient registration.',
                'image' => '/assets/images/gallery-opd.jpg',
            ],
            [
                'id' => 'gal-ot',
                'category' => 'Critical Care & OT',
                'tag' => 'ISO Class-100',
                'title' => 'HEPA Laminar-Flow Modular OT',
                'caption' => 'Positive-pressure surgical suite with HD laparoscopic towers and digital C-arm.',
                'image' => '/assets/images/facility-ot.jpg',
            ],
            [
                'id' => 'gal-icu',
                'category' => 'Critical Care & OT',
                'tag' => '1:1 Monitoring',
                'title' => 'Multi-Specialty Intensive Care Unit',
                'caption' => 'Ventilator-equipped ICU beds with central hemodynamic telemetry and HEPA isolation.',
                'image' => '/assets/images/facility-icu.jpg',
            ],
            [
                'id' => 'gal-cathlab',
                'category' => 'Critical Care & OT',
                'tag' => 'Cardiac & Neuro',
                'title' => 'Digital Angiography & Imaging Suite',
                'caption' => 'High-precision robotic C-arm suite with multi-pane live hemodynamic monitoring.',
                'image' => '/assets/images/gallery-cathlab.jpg',
            ],
            [
                'id' => 'gal-rad',
                'category' => 'Diagnostics & Lab',
                'tag' => '24*7 Spiral CT',
                'title' => 'Radiology & Cross-Sectional CT Wing',
                'caption' => 'Round-the-clock Multi-Slice CT, Digital DR X-Ray, and PACS console reporting.',
                'image' => '/assets/images/facility-radiology.jpg',
            ],
            [
                'id' => 'gal-lab',
                'category' => 'Diagnostics & Lab',
                'tag' => 'Automated LIS',
                'title' => '24*7 Clinical Pathology Laboratory',
                'caption' => 'Barcode-tracked hematology, biochemistry, and 45-minute STAT biomarker analyzers.',
                'image' => '/assets/images/facility-lab.jpg',
            ],
            [
                'id' => 'gal-suite',
                'category' => 'Patient Care',
                'tag' => 'Deluxe Suite',
                'title' => 'Private Deluxe Inpatient Suite',
                'caption' => 'Climate-controlled recovery room with smart bed, telemetry monitor, and nursing call.',
                'image' => '/assets/images/gallery-suite.jpg',
            ],
        ];
    }

    /**
     * Clinical & campus video tour links (supports YouTube, Vimeo, MP4, or external video URLs).
     * Replace `video_url` with any direct YouTube watch/youtu.be/MP4 URL to enable inline modal playback.
     *
     * @return array<int, array<string, string>>
     */
    public static function galleryVideos(): array
    {
        return [
            [
                'id' => 'vid-campus',
                'code' => 'VID-01',
                'category' => 'Campus Walkthrough',
                'duration' => '02:30',
                'title' => 'GM Hospitals Dual-Campus & 24*7 Emergency Tour',
                'caption' => 'Walkthrough of Nagarabhavi & Basaveshwaranagar emergency bays, smart OPD lobby, and triage.',
                'poster' => '/assets/images/gm-interior.jpg',
                'video_url' => 'https://www.youtube.com/results?search_query=GM+Hospitals+Nagarabhavi+Bengaluru',
            ],
            [
                'id' => 'vid-opd',
                'code' => 'VID-02',
                'category' => 'Campus Walkthrough',
                'duration' => '01:45',
                'title' => 'Digital OPD Check-In & Live Queue System',
                'caption' => 'How online APT passes, vitals sync, and GM_HMS token boards streamline consultations.',
                'poster' => '/assets/images/gallery-opd.jpg',
                'video_url' => 'https://www.youtube.com/results?search_query=GM+Hospitals+Bengaluru+OPD',
            ],
            [
                'id' => 'vid-ot',
                'code' => 'VID-03',
                'category' => 'Surgical & ICU',
                'duration' => '03:10',
                'title' => 'ISO Class-100 HEPA Laminar-Flow Modular OTs',
                'caption' => 'Inside our sterile surgical suites, HD laparoscopic towers, and digital C-arm units.',
                'poster' => '/assets/images/facility-ot.jpg',
                'video_url' => 'https://www.youtube.com/results?search_query=GM+Hospitals+Modular+Operation+Theatre',
            ],
            [
                'id' => 'vid-icu',
                'code' => 'VID-04',
                'category' => 'Surgical & ICU',
                'duration' => '02:20',
                'title' => 'Intensive Care Unit & Central Telemetry Monitoring',
                'caption' => '1:1 intensivist-supervised ICU bays, ventilator support, and HEPA isolation protocols.',
                'poster' => '/assets/images/facility-icu.jpg',
                'video_url' => 'https://www.youtube.com/results?search_query=GM+Hospitals+ICU+Critical+Care',
            ],
            [
                'id' => 'vid-cathlab',
                'code' => 'VID-05',
                'category' => 'Surgical & ICU',
                'duration' => '02:05',
                'title' => 'Digital Angiography & Cardiac Emergency Suite',
                'caption' => 'Rapid coronary evaluation, 2D Echo, and golden-hour chest pain stabilization.',
                'poster' => '/assets/images/gallery-cathlab.jpg',
                'video_url' => 'https://www.youtube.com/results?search_query=GM+Hospitals+Cardiology+Bengaluru',
            ],
            [
                'id' => 'vid-diagnostics',
                'code' => 'VID-06',
                'category' => 'Diagnostics',
                'duration' => '02:15',
                'title' => '24*7 Spiral CT, PACS Imaging & Automated Lab',
                'caption' => 'Cross-sectional CT scanning and barcode-tracked pathology with 45-minute STAT markers.',
                'poster' => '/assets/images/facility-radiology.jpg',
                'video_url' => 'https://www.youtube.com/results?search_query=GM+Hospitals+Diagnostics+CT+Lab',
            ],
        ];
    }
}

