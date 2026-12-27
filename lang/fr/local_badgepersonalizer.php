<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

// Chaînes de langue du plugin Badge Personalizer.

defined('MOODLE_INTERNAL') || die();

$string['badgenotconfigured'] = 'Ce badge n’est pas associé à une version nominative.';
$string['badgenotearned'] = 'Ce badge n’a pas été obtenu, ou il a expiré.';
$string['badgeslot'] = 'Badge du modèle {$a}';
$string['badgeslot_desc'] = 'Badge Moodle qui donne droit à l’image nominative du modèle {$a}.';
$string['caption'] = 'Mention au-dessus du nom';
$string['caption_default'] = 'Décerné à';
$string['caption_desc'] = 'Petit texte affiché au-dessus du nom dans le badge. Laisser vide pour ne rien afficher.';
$string['download'] = 'Télécharger mon badge';
$string['earnedon'] = 'Obtenu le {$a}';
$string['erasex1'] = 'Bord gauche (x1)';
$string['erasex2'] = 'Bord droit (x2)';
$string['erasey1'] = 'Bord haut (y1)';
$string['erasey2'] = 'Bord bas (y2)';
$string['fontcolor'] = 'Couleur du texte';
$string['fontsizemax'] = 'Taille maximale de la police (px)';
$string['fontsizemax_desc'] = 'La taille diminue automatiquement pour les noms longs.';
$string['fontsizemin'] = 'Taille minimale de la police (px)';
$string['intro'] = 'Téléchargez la version de vos badges portant votre nom et prénom. Chaque badge apparaît ici dès que vous l’avez obtenu.';
$string['labn'] = 'Modèle {$a}';
$string['maxwidth'] = 'Largeur maximale du nom (px)';
$string['maxwidth_desc'] = 'Au-delà, le texte est réduit puis tronqué avec « … ».';
$string['mybadges'] = 'Mes badges nominatifs';
$string['namecase'] = 'Format du nom';
$string['namecase_asis'] = 'Tel que saisi dans le profil';
$string['namecase_upper'] = 'Prénom + NOM en majuscules';
$string['nobadges'] = 'Aucun badge nominatif n’est configuré pour le moment.';
$string['nobaseimage'] = 'Image de base ou police introuvable pour ce badge.';
$string['nofreetype'] = 'L’extension PHP GD avec FreeType est nécessaire pour générer les badges nominatifs.';
$string['note'] = 'Votre badge officiel Moodle (vérifiable) reste disponible dans « Mes badges ». L’image ci-dessus en est la version personnalisée avec votre nom.';
$string['notearned'] = 'Pas encore obtenu';
$string['notset'] = '— Non défini —';
$string['pagetitle'] = 'Mes badges nominatifs';
$string['pluginname'] = 'Badge Personalizer';
$string['position'] = 'Position du nom';
$string['position_below'] = 'Sous le badge (à la place du libellé gris)';
$string['position_desc'] = '« Dans le badge » remplace le petit texte indicatif au centre du cercle par le nom du participant. Les noms longs passent sur deux lignes.';
$string['position_inside'] = 'Dans le badge (au centre du cercle)';
$string['preview'] = 'Aperçu';
$string['preview_help'] = 'Aperçu avec votre propre nom. Pour tester un nom long, ajoutez <code>&amp;name=Prénom NOM</code> à l’adresse de <code>/local/badgepersonalizer/preview.php?slot=1</code>.';
$string['privacy:metadata'] = 'Le plugin Badge Personalizer ne stocke aucune donnée personnelle. Le nom et le prénom sont ajoutés à l’image au moment de l’affichage ou du téléchargement.';
$string['regenerate_button'] = 'Régénérer maintenant';
$string['regenerate_done'] = '{$a} badge(s) régénéré(s).';
$string['regenerate_failed'] = '{$a} badge(s) n’ont pas pu être régénérés.';
$string['regenerate_help'] = 'Remplace, pour tous les participants qui ont déjà obtenu l’un des 4 badges, l’image du badge (pièce jointe, téléchargement, export) par la version avec leur nom. Aucun e-mail n’est renvoyé.';
$string['regenerate_title'] = 'Régénérer les badges déjà remis';
$string['settings_badges'] = 'Association des badges';
$string['settings_inside'] = 'Réglages fins — nom dans le badge';
$string['settings_inside_desc'] = 'Utilisés quand la position est « Dans le badge ». Dans la zone, seul le texte gris/noir est effacé : les lettres rouges et le texte courbe restent intacts.';
$string['settings_position'] = 'Position du nom';
$string['settings_regen'] = 'Badges déjà remis';
$string['settings_regen_desc'] = 'Les nouveaux badges sont personnalisés automatiquement à leur remise. Pour ceux déjà remis :';
$string['settings_text'] = 'Texte du nom';
$string['settings_text_desc'] = 'Réglages utilisés quand la position est « Sous le badge » (sauf le format du nom, commun aux deux).';
$string['settings_zone'] = 'Zone du libellé à remplacer';
$string['settings_zone_desc'] = 'Rectangle (en pixels) effacé sous le badge avant d’écrire le nom. Il recouvre le libellé gris d’origine.';
$string['textycenter'] = 'Position verticale du nom (px)';
$string['textycenter_desc'] = 'Ordonnée du centre du texte, mesurée depuis le haut de l’image (500 px de haut).';
$string['mail_body'] = '<p>Bonjour {$a->firstname},</p><p>Félicitations ! Vous trouverez en pièce jointe votre badge « {$a->badgename} » portant votre nom et prénom.</p><p>Vous pouvez aussi le consulter ici : <a href="{$a->badgelink}">{$a->badgelink}</a><br>et retrouver tous vos badges nominatifs sur la page <a href="{$a->mybadges}">Mes badges nominatifs</a>.</p>';
$string['mail_subject'] = 'Votre badge « {$a->badgename} » à votre nom';
$string['messageprovider:personalizedbadge'] = 'Badge nominatif (e-mail avec votre nom)';
$string['sendmail'] = 'Envoyer le badge nominatif par e-mail';
$string['sendmail_desc'] = 'Quand le badge est remis automatiquement (achèvement d’une activité ou d’un cours), Moodle envoie son e-mail avant que le nom soit ajouté. Si cette case est cochée, le participant reçoit juste après un second e-mail avec son badge nominatif en pièce jointe.';
$string['resend_button'] = 'Envoyer l’e-mail';
$string['resend_done'] = 'E-mail envoyé à {$a->user} avec le badge « {$a->badge} » à son nom.';
$string['resend_failed'] = 'L’e-mail n’a pas pu être envoyé à {$a->user}.';
$string['resend_help'] = 'Envoyer à {$a->user} un e-mail avec son badge « {$a->badge} » à son nom en pièce jointe ? Aucun autre participant n’est concerné.';
$string['resend_title'] = 'Renvoyer le badge nominatif';
$string['formerplugin'] = 'Ancien plugin détecté';
$string['formerplugin_desc'] = 'L’ancien plugin « local_badgenom » est toujours installé. Désinstallez-le (Administration du site > Plugins > Vue d’ensemble), sinon les deux plugins agissent sur chaque badge et les participants reçoivent des e-mails en double.';
