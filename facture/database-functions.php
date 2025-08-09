<?php
// Fichier: db-functions.php

function createInvoice($conn, $clientData, $items) {
    try {
        // Début de la transaction
        $conn->beginTransaction();

        // Insertion du client
        $clientStmt = $conn->prepare("
            INSERT INTO clients (nom, adresse, numero) 
            VALUES (:nom, :adresse, :numero)
        ");
        
        $clientStmt->execute([
            ':nom' => $clientData['nom'],
            ':adresse' => $clientData['adresse'],
            ':numero' => $clientData['numero']
        ]);
        
        $clientId = $conn->lastInsertId();

        // Génération du numéro de facture
        $numeroFacture = 'FAC-' . date('Ymd') . '-' . str_pad($clientId, 4, '0', STR_PAD_LEFT);

        // Calcul des totaux
        $montantHT = 0;
        foreach ($items as $item) {
            $montantHT += $item['prix_unitaire'] * $item['quantite'];
        }
        $tva = $montantHT * 0.20;
        $montantTTC = $montantHT + $tva;

        // Insertion de la facture
        $factureStmt = $conn->prepare("
            INSERT INTO factures (numero_facture, client_id, montant_ht, tva, montant_ttc) 
            VALUES (:numero_facture, :client_id, :montant_ht, :tva, :montant_ttc)
        ");
        
        $factureStmt->execute([
            ':numero_facture' => $numeroFacture,
            ':client_id' => $clientId,
            ':montant_ht' => $montantHT,
            ':tva' => $tva,
            ':montant_ttc' => $montantTTC
        ]);
        
        $factureId = $conn->lastInsertId();

        // Insertion des articles
        $itemStmt = $conn->prepare("
            INSERT INTO articles_facture (facture_id, description, prix_unitaire, quantite, total) 
            VALUES (:facture_id, :description, :prix_unitaire, :quantite, :total)
        ");

        foreach ($items as $item) {
            $itemStmt->execute([
                ':facture_id' => $factureId,
                ':description' => $item['description'],
                ':prix_unitaire' => $item['prix_unitaire'],
                ':quantite' => $item['quantite'],
                ':total' => $item['prix_unitaire'] * $item['quantite']
            ]);
        }

        // Validation de la transaction
        $conn->commit();
        return ['success' => true, 'invoice_id' => $factureId, 'numero_facture' => $numeroFacture];
        
    } catch (Exception $e) {
        // Annulation de la transaction en cas d'erreur
        $conn->rollBack();
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

function deleteInvoice($conn, $numeroFacture) {
    try {
        // Début de la transaction
        $conn->beginTransaction();

        // Récupération de l'ID de la facture
        $stmt = $conn->prepare("SELECT id FROM factures WHERE numero_facture = :numero_facture");
        $stmt->execute([':numero_facture' => $numeroFacture]);
        $factureId = $stmt->fetchColumn();

        if (!$factureId) {
            throw new Exception('Facture non trouvée');
        }

        // Suppression des articles liés
        $stmt = $conn->prepare("DELETE FROM articles_facture WHERE facture_id = :facture_id");
        $stmt->execute([':facture_id' => $factureId]);

        // Suppression de la facture
        $stmt = $conn->prepare("DELETE FROM factures WHERE id = :facture_id");
        $stmt->execute([':facture_id' => $factureId]);

        // Validation de la transaction
        $conn->commit();
        return true;

    } catch (Exception $e) {
        // Annulation de la transaction en cas d'erreur
        $conn->rollBack();
        throw $e;
    }
}


function getInvoiceHistory($conn) {
    $stmt = $conn->prepare("
        SELECT f.numero_facture, f.date_creation, c.nom as client, 
               f.montant_ttc, f.statut
        FROM factures f
        JOIN clients c ON f.client_id = c.id
        ORDER BY f.date_creation DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getInvoiceDetails($conn, $numeroFacture) {
    $stmt = $conn->prepare("
        SELECT f.*, c.*, af.*
        FROM factures f
        JOIN clients c ON f.client_id = c.id
        JOIN articles_facture af ON f.id = af.facture_id
        WHERE f.numero_facture = :numero_facture
    ");
    $stmt->execute([':numero_facture' => $numeroFacture]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Amélioration de la fonction updateInvoiceStatus existante
function updateInvoiceStatus($conn, $numeroFacture, $statut) {
    try {
        $stmt = $conn->prepare("
            UPDATE factures 
            SET statut = :statut,
                date_modification = CURRENT_TIMESTAMP
            WHERE numero_facture = :numero_facture
        ");

        $result = $stmt->execute([
            ':statut' => $statut,
            ':numero_facture' => $numeroFacture
        ]);

        if ($stmt->rowCount() === 0) {
            throw new Exception('Facture non trouvée');
        }

        return true;
    } catch (Exception $e) {
        error_log('Erreur lors de la mise à jour du statut: ' . $e->getMessage());
        return false;
    }
}
