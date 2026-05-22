<?php require_once 'includes/header.php'; ?>
<?php require_once 'includes/db.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-slides">
        <div class="slide active"
            style="background-image: url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=2000&auto=format&fit=crop');">
        </div>
        <div class="slide"
            style="background-image: url('https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=2000&auto=format&fit=crop');">
        </div>
        <div class="slide"
            style="background-image: url('https://images.unsplash.com/photo-1613490908578-8316dfa996df?q=80&w=2000&auto=format&fit=crop');">
        </div>
    </div>
    <div class="hero-content">
        <h1>Descubre tu refugio perfecto</h1>
        <p>Experimenta el pináculo de la vida de lujo con Lumina Homes. Colección curada de propiedades exclusivas en
            todo el mundo.</p>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about">
    <h2>Nuestra Misión</h2>
    <p>En Lumina Homes, redefinimos el concepto de habitabilidad. Ofrecemos mucho más que propiedades; brindamos
        espacios arquitectónicos distinguidos, diseñados para elevar tú estilo de vida. La elegancia artesanal, la
        transparencia y una dedicación incomparable al servicio, son los pilares de nuestra agencia boutique.</p>
</section>

<!-- Properties Section -->
<section id="properties" class="properties-container">
    <div class="categories">
        <button class="category-tab active" data-category="all">Todos</button>
        <button class="category-tab" data-category="apartamentos">Apartamentos</button>
        <button class="category-tab" data-category="casas">Casas</button>
        <button class="category-tab" data-category="negocios">Negocios</button>
        <button class="category-tab" data-category="terrenos">Terrenos</button>
    </div>

    <div class="property-grid">
        <?php foreach ($mock_properties as $prop): ?>
            <div class="property-card" data-category="<?php echo htmlspecialchars($prop['category']); ?>">
                <div class="property-img">
                    <span class="property-status"><?php echo htmlspecialchars($prop['status']); ?></span>
                    <img src="<?php echo htmlspecialchars($prop['image']); ?>"
                        alt="<?php echo htmlspecialchars($prop['title']); ?>">
                </div>
                <div class="property-details">
                    <div class="property-price"><?php echo htmlspecialchars($prop['price']); ?></div>
                    <h3 style="margin-bottom: 5px; font-weight: 600;"><?php echo htmlspecialchars($prop['title']); ?></h3>
                    <div class="property-location">
                        <i data-feather="map-pin" style="width: 14px;"></i>
                        <?php echo htmlspecialchars($prop['location']); ?>
                    </div>
                    <?php if ($prop['category'] == 'casas' || $prop['category'] == 'apartamentos'): ?>
                        <div class="property-meta">
                            <span><i data-feather="grid" style="width: 14px;"></i>
                                <?php echo htmlspecialchars($prop['beds']); ?> Camas</span>
                            <span><i data-feather="droplet" style="width: 14px;"></i>
                                <?php echo htmlspecialchars($prop['baths']); ?> Baños</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Property Modal (Simulated Detail View) -->
<div class="modal" id="propertyModal">
    <div class="modal-content">
        <button class="close-modal">&times;</button>
        <div class="modal-gallery">
            <img src="https://images.unsplash.com/photo-1600607686527-6fb886090705?q=80&w=1600&auto=format&fit=crop"
                alt="Gallery Details">
        </div>
        <div class="modal-info">
            <h2 style="font-size: 2rem; margin-bottom: 10px;">Detalles de la Propiedad</h2>
            <p style="color: var(--tobacco); margin-bottom: 20px;">Explora la galería y los planos detallados de esta
                increíble propiedad exclusiva. Amplios espacios y luz natural.</p>
            <button class="btn-submit" style="background-color: var(--mahogany);">Agendar Visita</button>
        </div>
    </div>
</div>

<!-- Agents Section -->
<section id="agents" class="agents">
    <h2>Nuestros Expertos</h2>
    <div class="agents-grid">
        <div class="agent-card">
            <div class="agent-img">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop"
                    alt="Agente 1">
            </div>
            <h3 class="agent-name">Julian Vanderbilt</h3>
            <div class="agent-role">Socio Director</div>
        </div>
        <div class="agent-card">
            <div class="agent-img">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop"
                    alt="Agente 2">
            </div>
            <h3 class="agent-name">Eleanor Sterling</h3>
            <div class="agent-role">Asesora Principal de Lujo</div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section id="contact" class="contact-section">
    <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 40px;">Hablemos de su próximo hogar</h2>
    <form class="contact-form" action="api/contact.php" method="POST">
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1; min-width: 250px;">
                <input type="text" name="name" placeholder="Su Nombre Completo" required>
            </div>
            <div class="form-group" style="flex: 1; min-width: 250px;">
                <input type="email" name="email" placeholder="Correo Electrónico" required>
            </div>
        </div>
        <div class="form-group">
            <textarea name="message" placeholder="¿En qué podemos ayudarle?" required></textarea>
        </div>
        <button type="submit" class="btn-submit">Enviar Mensaje</button>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>