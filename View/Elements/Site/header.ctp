<?php if( isset($layout) && $layout == 'sace' ) : ?>

    <nav class="navbar navbar-static-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="<?php echo Router::url('/');?>" class="navbar-brand">
                    <i class="fa fa-graduation-cap fa-lg"></i>&nbsp;
                    <strong><?php echo Configure::read('Universidad.Siglas')?></strong>
                </a>
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
                <ul class="nav navbar-nav">
                    <?php if( !OUTSERVICE ) : ?>
                    <li><a href="#">Noticias <span class="sr-only">(current)</span></a></li>
                    <li><a href="#">Contacto</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Registro&nbsp;<span class="caret"></span></a>
                        <ul class="dropdown-menu" role="menu">
                            <li>
                                <?php echo $this->Html->link('Aspirante',
                                    array('controller' => 'aspirantes', 'action' => 'registro')) 
                                ?>
                            </li>
                            <li><a href="<?php echo Router::url('/profesor');?>">Docente</a></li>
                            <li><a href="#">Estudiante</a></li>
                            <li class="divider"></li>                        
                            <li>
                                <?php echo $this->Html->link('Olvidó la contrase&ntilde;a',
                                    array('controller' => 'usuarios', 'action' => 'nuevaclave'),
                                    array('escape' => false));
                                ?>
                            </li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <?php if( !isset($userActivo) && !OUTSERVICE ) :?>
                        <li>
                            <?php echo $this->Html->link('<i class="fa fa-sign-in"></i>&nbsp;Ingresar</a>',
                                array('controller' => 'usuarios', 'action' => 'login'),
                                array('escape' => false));
                            ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

<?php else : ?>

    <a href="<?php echo $this->Html->url('/')?>" class="logo">
        <span class="logo-mini visible-xs">
            <i class="fa fa-graduation-cap"></i>&nbsp;
            <strong><?php echo Configure::read('Universidad.Siglas');?></strong>
        </span>
        <span class="logo-lg hidden-xs">
            <i class="fa fa-graduation-cap"></i>&nbsp;
            <strong><?php echo Configure::read('Sistema.Siglas');?></strong>
        </span>
    </a>
    <nav class="navbar navbar-static-top" role="navigation">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>
        <span class="navbar-brand titulo hidden-xs">
            <strong><?php echo Configure::read('Universidad.Nombre');?></strong>
        </span>
        <span class="navbar-brand logo-lg visible-xs">
            <strong><?php echo Configure::read('Sistema.Siglas');?></strong>
        </span>
        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <?php echo $this->Html->image('Site/logo128.png',array('class' => 'user-image', 'alt' => 'User Image'));?>
                        <span class="hidden-xs"><?php echo $userActivo['alias'];?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="user-header">
                            <?php echo $this->Html->image('Site/avatar_generico.png',array('class' => 'img-circle', 'alt' => 'User Image'));?>
                            <p>
                                <?php echo $userActivo['name'];?>
                                <small>
                                    <?php echo $this->Time->format($userActivo['created'],'%B %e, %Y %H:%M %p');?>
                                    <br>
                                    <?php echo $userActivo['Rol']['nombre']; ?>
                                </small>
                            </p>
                        </li>
                        <li class="user-body">
                            <div class="row">
                                <div class="col-xs-12 text-center">
                                    <a href="<?php echo $this->Html->url('/cambiaclave');?>" class="btn btn-sm btn-default"><i class="fa fa-key"></i>&nbsp;Cambiar Contrase&ntilde;a</a>
                                </div>
                            </div>
                        </li>
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="<?php echo $this->Html->url('/perfil');?>" class="btn btn-sm bg-orange"><i class="fa fa-user"></i>&nbsp;Perfil</a>
                            </div>
                            <div class="pull-right">
                                <a href="<?php echo $this->Html->url('/logout');?>" class="btn btn-sm bg-maroon"><i class="fa fa-sign-out"></i>&nbsp;Cerrar</a>
                            </div>
                        </li>
                    </ul>					
                </li>
                <?php if( $this->Session->check('Auth.User') && $userActivo['rol_id'] == 1 ) : ?>
                    <li>
                        <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

<?php endif ; ?>

