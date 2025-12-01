<?php
{% extends 'base.html.twig' %}

{% block title %}Votre Panier{% endblock %}

{% block body %}
<h1>Votre Panier</h1>

{% if items is empty %}
    <p>Votre panier est vide.</p>
{% else %}
    <div class="panier-container" style="display:flex; gap:40px; flex-wrap:wrap;">
        <div class="panier-items" style="flex:2;">
            {% set total = 0 %}
            {% for item in items %}
                {% set sous_total = item.produit.prix * item.quantite %}
                {% set total = total + sous_total %}
                <div class="panier-item" style="border:1px solid #ccc; padding:15px; margin-bottom:15px; border-radius:8px;">
                    <img src="{{ asset('images/' ~ item.produit.image) }}" alt="{{ item.produit.nom }}" style="width:120px; height:120px; object-fit:contain; float:left; margin-right:15px;">
                    <div class="item-details">
                        <h3>{{ item.produit.nom }}</h3>
                        <p>Prix unitaire : {{ item.produit.prix }} TND</p>
                        <p>Quantité : {{ item.quantite }}</p>
                        <p>Sous-total : {{ sous_total|number_format(3, '.', ',') }} TND</p>
                        <a href="{{ path('panier_supprimer', {id: item.id}) }}" style="color:red;">Supprimer</a>
                    </div>
                    <div style="clear:both;"></div>
                </div>
            {% endfor %}
        </div>

        <div class="panier-resume" style="flex:1; border:1px solid #ccc; padding:15px; border-radius:8px;">
            <h2>Résumé de la commande</h2>
            <p>Sous-total : <strong>{{ total|number_format(3, '.', ',') }} TND</strong></p>
            <p>Frais de livraison : <strong>7.000 TND</strong></p>
            <p class="total">Total : <strong>{{ (total + 7)|number_format(3, '.', ',') }} TND</strong></p>
            <form action="{{ path('commande_pass') }}" method="post">
                <button type="submit" style="background:#cb82b7; color:#fff; border:none; padding:10px 15px; border-radius:5px; cursor:pointer;">Passer la commande</button>
            </form>
        </div>
    </div>
{% endif %}
{% endblock %}

