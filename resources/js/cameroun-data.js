// ============================================
// Données Complètes du Cameroun
// Régions, Départements et Communes
// ============================================

const cameroonData = {
    adamaoua: {
        nom: 'Adamaoua',
        departements: {
            djerem: {
                nom: 'Djerem',
                communes: ['Tibati', 'Ngaoundéré', 'Meiganga', 'Tignère', 'Belel']
            },
            faro: {
                nom: 'Faro',
                communes: ['Garoua', 'Goundé', 'Poli', 'Toula', 'Faral']
            },
            mayo_banyo: {
                nom: 'Mayo-Banyo',
                communes: ['Banyo', 'Tignère', 'Yoko', 'Balleng', 'Bamali']
            },
            mayo_darlé: {
                nom: 'Mayo-Darlé',
                communes: ['Goulfey', 'Guider', 'Figuil', 'Poli', 'Gara']
            }
        }
    },
    centre: {
        nom: 'Centre',
        departements: {
            lekie: {
                nom: 'Lekie',
                communes: ['Yaoundé 1er', 'Yaoundé 2e', 'Yaoundé 3e', 'Yaoundé 4e', 'Yaoundé 5e', 'Yaoundé 6e', 'Elig-Nzeng', 'Okola', 'Mbankomo']
            },
            mefou_afamba: {
                nom: 'Mefou-et-Afamba',
                communes: ['Soa', 'Nkoteng', 'Obala', 'Ntoung', 'Mbankomo', 'Akoeman', 'Nkometou']
            },
            nyong_mfoumou: {
                nom: 'Nyong-et-Mfoumou',
                communes: ['Mbalmayo', 'Ngomedzap', 'Akonolinga', 'Eseka', 'Monatèle', 'Ayos']
            },
            mbam_djerem: {
                nom: 'Mbam-et-Djerem',
                communes: ['Bafia', 'Konye', 'Kimbi', 'Magba', 'Balek', 'Nkong']
            }
        }
    },
    est: {
        nom: 'Est',
        departements: {
            boumba_ngoko: {
                nom: 'Boumba-et-Ngoko',
                communes: ['Batouri', 'Ngoumou', 'Somalomo', 'Doume', 'Kika', 'Gat']
            },
            haut_nyong: {
                nom: 'Haut-Nyong',
                communes: ['Abong-Mbang', 'Messamena', 'Ayos', 'Lomie', 'Somalomo', 'Djadom']
            },
            kadei: {
                nom: 'Kadei',
                communes: ['Batibo', 'Belabo', 'Gat', 'Ndelele', 'Ngovayang', 'Doume']
            },
            lom_djerem: {
                nom: 'Lom-et-Djerem',
                communes: ['Lomié', 'Somalomo', 'Messok', 'Djadom']
            }
        }
    },
    extreme_nord: {
        nom: 'Extrême-Nord',
        departements: {
            diamare: {
                nom: 'Diamaré',
                communes: ['Maroua', 'Kaélé', 'Salak', 'Gazawa', 'Gara', 'Petté']
            },
            mayo_danay: {
                nom: 'Mayo-Danay',
                communes: ['Yagoua', 'Guider', 'Kar', 'Mayo-Lup', 'Goulfey', 'Gara']
            },
            mayo_sava: {
                nom: 'Mayo-Sava',
                communes: ['Mora', 'Kolofata', 'Mokolo', 'Mozogo', 'Godé', 'Bourha']
            },
            logone_chari: {
                nom: 'Logone-et-Chari',
                communes: ['Kousseri', 'Fotokol', 'Gaoua', 'Blangoua', 'Maga', 'Logone-Birni']
            }
        }
    },
    littoral: {
        nom: 'Littoral',
        departements: {
            moungo: {
                nom: 'Moungo',
                communes: ['Douala', 'Douala 1er', 'Douala 2e', 'Douala 3e', 'Douala 4e', 'Douala 5e', 'Douala 6e', 'Yabassi', 'Loum', 'Mbanga']
            },
            sanaga_maritime: {
                nom: 'Sanaga-Maritime',
                communes: ['Edéa', 'Dibamba', 'Mouanko', 'Nkongsamba', 'Manjo', 'Lékie']
            },
            wouri: {
                nom: 'Wouri',
                communes: ['Douala', 'Limbe', 'Tiko', 'Bota', 'Beau-Terrain', 'Buea']
            },
            fako: {
                nom: 'Fako',
                communes: ['Limbe', 'Tiko', 'Buea', 'Idenau', 'Kumba', 'Muyuka']
            }
        }
    },
    nord: {
        nom: 'Nord',
        departements: {
            benoue: {
                nom: 'Bénoué',
                communes: ['Garoua', 'Bétaré-Oya', 'Gaoua', 'Kaele', 'Gara', 'Bouare']
            },
            mayo_louti: {
                nom: 'Mayo-Louti',
                communes: ['Guider', 'Figuil', 'Mayo-Lup', 'Gara', 'Garoua', 'Poli']
            },
            mayo_rey: {
                nom: 'Mayo-Rey',
                communes: ['Ngaoundéré', 'Tibati', 'Ngaoundal', 'Belel', 'Tignère']
            }
        }
    },
    nord_ouest: {
        nom: 'Nord-Ouest',
        departements: {
            menchum: {
                nom: 'Menchum',
                communes: ['Menchum', 'Oku', 'Tadu', 'Wum', 'Nso', 'Ako']
            },
            mezam: {
                nom: 'Mezam',
                communes: ['Bamenda', 'Tubah', 'Bafut', 'Mankon', 'Batibo', 'Kumbo']
            },
            momo: {
                nom: 'Momo',
                communes: ['Kumbo', 'Nkambe', 'Njinikom', 'Ako', 'Nso', 'Mbengwi']
            },
            boyo: {
                nom: 'Boyo',
                communes: ['Kumbo', 'Nkambe', 'Foumbot', 'Foumban', 'Bangwa', 'Mifi']
            }
        }
    },
    ouest: {
        nom: 'Ouest',
        departements: {
            bamboutos: {
                nom: 'Bamboutos',
                communes: ['Mbouda', 'Santchou', 'Dschang', 'Balengou', 'Batoufam', 'Fokoue']
            },
            menouba: {
                nom: 'Menouba',
                communes: ['Bafoussam', 'Galim', 'Baham', 'Tsinté', 'Bandjoun', 'Fontem']
            },
            hauts_plateaux: {
                nom: 'Hauts-Plateaux',
                communes: ['Bafoussam', 'Dschang', 'Foumban', 'Mbouda', 'Djapoum', 'Bambui']
            },
            koung_khi: {
                nom: 'Koung-Khi',
                communes: ['Foumban', 'Tignere', 'Foumbot', 'Njinikom']
            }
        }
    },
    sud: {
        nom: 'Sud',
        departements: {
            dja_lobo: {
                nom: 'Dja-et-Lobo',
                communes: ['Sangmélima', 'Dja', 'Lomié', 'Bengbis', 'Makoussala', 'Djoum']
            },
            ocean: {
                nom: 'Océan',
                communes: ['Kribi', 'Lolodorf', 'Ngwei', 'Akom II', 'Akom', 'Mvie']
            },
            vallée_du_ntem: {
                nom: 'Vallée-du-Ntem',
                communes: ['Ebolowa', 'Oveng', 'Aminétyé', 'Akom', 'Nsanaragang', 'Ambam']
            }
        }
    },
    sud_ouest: {
        nom: 'Sud-Ouest',
        departements: {
            fako: {
                nom: 'Fako',
                communes: ['Limbé', 'Tiko', 'Buea', 'Idenau', 'Molyko', 'Muyuka']
            },
            manyu: {
                nom: 'Manyu',
                communes: ['Mamfe', 'Akwaya', 'Eyumojock', 'Besongabang', 'Bachuo', 'Okuku']
            },
            meme: {
                nom: 'Meme',
                communes: ['Kumba', 'Muyuka', 'Muea', 'Tombel', 'Konye', 'Aleme']
            }
        }
    }
};

// Export pour utilisation dans d'autres fichiers (ES module)
export default cameroonData;
