package views;

import controllers.AuteurController;
import controllers.OeuvreController;
import models.Auteur;
import models.Oeuvre;

import javax.swing.*;
import javax.swing.table.DefaultTableModel;
import javax.swing.table.TableCellRenderer;
import javax.swing.table.TableCellEditor;
import java.awt.*;
import java.awt.event.*;
import java.util.List;

/**
 * Vue pour afficher la liste des œuvres avec actions
 * ---------------------------------------------------
 * Objectifs pédagogiques BTS SIO :
 * - Comprendre la notion de "Vue" dans le modèle MVC (ici : interface
 * graphique).
 * - Manipuler un tableau (JTable) pour afficher des données issues de la base.
 * - Ajouter, modifier et supprimer des œuvres via des formulaires.
 * - Utiliser une liste déroulante (JComboBox) pour choisir un auteur.
 */
public class OeuvreView extends JFrame {

    // Contrôleurs (lien entre la Vue et le Modèle / base de données)
    private OeuvreController oeuvreController;
    private AuteurController auteurController;

    // Modèle de données du tableau et tableau graphique
    private DefaultTableModel tableModel;
    private JTable table;

    /**
     * Constructeur de la Vue
     * ----------------------
     * On prépare ici la fenêtre principale (titre, taille, contenu...).
     */
    public OeuvreView(OeuvreController oeuvreController, AuteurController auteurController) {
        this.oeuvreController = oeuvreController;
        this.auteurController = auteurController;

        // Paramètres de la fenêtre principale
        setTitle("Liste des œuvres");
        setSize(700, 400);
        setLocationRelativeTo(null); // Centre la fenêtre
        setDefaultCloseOperation(JFrame.DISPOSE_ON_CLOSE);

        // 1. Récupération de toutes les œuvres depuis le contrôleur
        List<Oeuvre> oeuvres = oeuvreController.fetchAllOeuvres();

        // 2. Définition des colonnes du tableau
        String[] colonnes = { "ID", "Nom de l'œuvre", "Auteur", "Modifier", "Supprimer" };
        tableModel = new DefaultTableModel(colonnes, 0) {
            @Override
            public boolean isCellEditable(int row, int column) {
                // seules les colonnes "Modifier" et "Supprimer" sont interactives
                return column >= 3;
            }
        };

        // 3. Remplissage du tableau avec les œuvres existantes
        for (Oeuvre o : oeuvres) {
            Auteur auteur = auteurController.findAuteurById(o.getIdAuteur());
            tableModel.addRow(new Object[] {
                    o.getIdOeuvre(),
                    o.getNomOeuvre(),
                    auteur != null ? auteur.toString() : "Inconnu", // si pas trouvé
                    "Modifier",
                    "Supprimer"
            });
        }

        // 4. Création du tableau graphique
        table = new JTable(tableModel);

        // 5. Ajout de boutons dans les colonnes "Modifier" et "Supprimer"
        table.getColumn("Modifier").setCellRenderer(new ButtonRenderer());
        table.getColumn("Modifier").setCellEditor(new ButtonEditor(new JCheckBox(), "Modifier"));

        table.getColumn("Supprimer").setCellRenderer(new ButtonRenderer());
        table.getColumn("Supprimer").setCellEditor(new ButtonEditor(new JCheckBox(), "Supprimer"));

        // 6. Ajout du tableau avec une barre de défilement
        JScrollPane scrollPane = new JScrollPane(table);
        add(scrollPane, BorderLayout.CENTER);

        // 7. Bouton d’ajout d’une nouvelle œuvre (en bas de la fenêtre)

        // ------ CODER ICI -----
        // Ligne 93 : Ajout d'un bouton "Ajouter Oeuvre" à l'interface
        // Ce bouton permettra à l'utilisateur d'ouvrir le formulaire
        // ou de déclencher l'action pour ajouter une nouvelle oeuvre.
        // Objectifs pédagogiques BTS SIO :
        // 1. Comprendre l'ajout de composants Swing à une interface.
        // 2. Utiliser les ActionListener pour gérer les interactions.
        // 3. Respecter le modèle MVC en appelant le contrôleur approprié.

    }

    /**
     * Formulaire pour ajouter ou modifier une œuvre
     * ---------------------------------------------
     * 
     * @param oeuvre : objet existant si modification, sinon null pour un ajout
     */
    private void showOeuvreForm(Oeuvre oeuvre) {
        JDialog dialog = new JDialog(this, "Formulaire œuvre", true);
        dialog.setSize(350, 200);
        dialog.setLayout(new GridLayout(3, 2, 10, 10));
        dialog.setLocationRelativeTo(this);

        // Champs du formulaire
        JLabel nomLabel = new JLabel("Nom de l'œuvre :");
        JTextField nomField = new JTextField();
        JLabel auteurLabel = new JLabel("Auteur :");
        JComboBox<Auteur> auteurCombo = new JComboBox<>();

        // Remplissage de la liste déroulante avec les auteurs disponibles
        List<Auteur> auteurs = auteurController.fetchAllAuteurs();
        for (Auteur a : auteurs) {
            auteurCombo.addItem(a);
        }

        // Pré-remplissage si modification
        if (oeuvre != null) {
            nomField.setText(oeuvre.getNomOeuvre());
            Auteur selectedAuteur = auteurController.findAuteurById(oeuvre.getIdAuteur());
            auteurCombo.setSelectedItem(selectedAuteur);
        }

        // Bouton d’enregistrement
        JButton saveButton = new JButton("Enregistrer");
        saveButton.addActionListener(e -> {
            String nom = nomField.getText().trim();
            Auteur auteurSelectionne = (Auteur) auteurCombo.getSelectedItem();

            // Vérification des champs
            if (nom.isEmpty() || auteurSelectionne == null) {
                JOptionPane.showMessageDialog(dialog, "Nom et auteur requis !");
                return;
            }

            // Cas 1 : ajout
            if (oeuvre == null) {
                boolean success = oeuvreController.createOeuvre(nom, auteurSelectionne.getIdAuteur());
                if (success)
                    JOptionPane.showMessageDialog(dialog, "Œuvre ajoutée !");
                else
                    JOptionPane.showMessageDialog(dialog, "Erreur ou doublon !");
            }
            // Cas 2 : modification
            else {
                boolean success = oeuvreController.modifyOeuvre(
                        oeuvre.getIdOeuvre(), nom, auteurSelectionne.getIdAuteur());
                if (success)
                    JOptionPane.showMessageDialog(dialog, "Œuvre modifiée !");
                else
                    JOptionPane.showMessageDialog(dialog, "Erreur ou doublon !");
            }

            dialog.dispose();
            refreshTable(); // met à jour le tableau
        });

        // Ajout des composants dans la fenêtre
        dialog.add(nomLabel);
        dialog.add(nomField);
        dialog.add(auteurLabel);
        dialog.add(auteurCombo);
        dialog.add(new JLabel()); // espace vide
        dialog.add(saveButton);

        dialog.setVisible(true);
    }

    /**
     * Rafraîchit le tableau après ajout / modification / suppression
     */
    private void refreshTable() {
        tableModel.setRowCount(0); // vide le tableau
        List<Oeuvre> oeuvres = oeuvreController.fetchAllOeuvres();
        for (Oeuvre o : oeuvres) {
            Auteur auteur = auteurController.findAuteurById(o.getIdAuteur());
            tableModel.addRow(new Object[] {
                    o.getIdOeuvre(),
                    o.getNomOeuvre(),
                    auteur != null ? auteur.toString() : "Inconnu",
                    "Modifier",
                    "Supprimer"
            });
        }
    }

    // ---------------------
    // Classes internes pour gérer les boutons du tableau
    // ---------------------

    /**
     * Permet d’afficher un bouton dans une cellule du tableau.
     */
    class ButtonRenderer extends JButton implements TableCellRenderer {
        public ButtonRenderer() {
            setOpaque(true);
        }

        @Override
        public Component getTableCellRendererComponent(JTable table, Object value,
                boolean isSelected, boolean hasFocus,
                int row, int column) {
            setText((value == null) ? "" : value.toString());
            return this;
        }
    }

    /**
     * Gère l’action quand on clique sur un bouton (Modifier ou Supprimer).
     */
    class ButtonEditor extends DefaultCellEditor {
        private String label; // texte du bouton
        private JButton button;
        private boolean clicked;
        private int row; // ligne concernée

        public ButtonEditor(JCheckBox checkBox, String label) {
            super(checkBox);
            button = new JButton();
            button.setOpaque(true);
            this.label = label;
            button.addActionListener(e -> fireEditingStopped()); // déclenche l’action
        }

        @Override
        public Component getTableCellEditorComponent(JTable table, Object value,
                boolean isSelected, int row, int column) {
            button.setText(label);
            this.row = row;
            clicked = true;
            return button;
        }

        @Override
        public Object getCellEditorValue() {
            if (clicked) {
                int id = (int) table.getValueAt(row, 0); // récupère l’ID de l’œuvre

                // Cas 1 : suppression
                if (label.equals("Supprimer")) {
                    int confirm = JOptionPane.showConfirmDialog(OeuvreView.this,
                            "Supprimer cette œuvre ?", "Confirmer", JOptionPane.YES_NO_OPTION);
                    if (confirm == JOptionPane.YES_OPTION) {
                        boolean success = oeuvreController.removeOeuvre(id);
                        if (success)
                            JOptionPane.showMessageDialog(OeuvreView.this, "Œuvre supprimée !");
                        else
                            JOptionPane.showMessageDialog(OeuvreView.this, "Erreur ou œuvre liée !");
                        refreshTable();
                    }
                }
                // Cas 2 : modification
                else if (label.equals("Modifier")) {
                    Oeuvre o = null;
                    for (Oeuvre oeuvre : oeuvreController.fetchAllOeuvres()) {
                        if (oeuvre.getIdOeuvre() == id) {
                            o = oeuvre;
                            break;
                        }
                    }
                    if (o != null)
                        showOeuvreForm(o);
                }
            }
            clicked = false;
            return label;
        }

        @Override
        public boolean stopCellEditing() {
            clicked = false;
            return super.stopCellEditing();
        }
    }

    /**
     * Affiche la fenêtre principale de l’application.
     */
    public void showWindow() {
        setVisible(true);
    }
}
