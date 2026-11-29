create table empresa(
codigo_empresa serial not null primary key,
nome_empresa varchar(50),
cnpj_empresa varchar(18) unique
);

create table usuario(
codigo_usuario serial not null primary key,
codigo_empresa int not null,
nome_usuario varchar(50),
email_usuario varchar(50) unique,
funcao_usuario varchar(50) not null,
senha_usuario text,
status_usuario bool,
avatar_usuario text,
constraint fk_usuario_empresa foreign key(codigo_empresa) references empresa(codigo_empresa)
);

create table categoria_produto(
codigo_categoria_produto serial not null primary key,
codigo_empresa int not null,
descricao_categoria_produto varchar(50),
status_categoria_produto bool,
data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
constraint fk_codigo_empresa_categoria_produto foreign key(codigo_empresa) references empresa(codigo_empresa)
);

create table produto_foto(
    codigo_produto_foto serial not null primary key,
    nome_foto varchar(50),
    foto_produto text not null,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

create table produto(
    codigo_produto serial not null primary key,
    codigo_empresa int not null,
    codigo_categoria_produto int not null,
    codigo_foto_produto int not null,
    sku_produto varchar(50) not null,
    nome_produto varchar(150),
    descricao_produto text,
    valor_compra numeric(10,2),
    valor_venda numeric(10,2),    
    status_produto bool not null,
    tipo_produto bool not null,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    constraint fk_codigo_empresa_produto foreign key(codigo_empresa) references empresa(codigo_empresa),
    constraint fk_codigo_categoria_produto_produto foreign key(codigo_categoria_produto) references categoria_produto(codigo_categoria_produto),
    constraint fk_codigo_foto_produto_produto foreign key(codigo_foto_produto) references produto_foto(codigo_produto_foto)
);

create table produto_composicao(
    codigo_produto_composicao serial not null primary key,
    codigo_produto int not null,
    codigo_composicao int not null,
    quantidade_item int not null,
    constraint fk_codigo_produto_produto_composicao foreign key(codigo_produto) references produto(codigo_produto),
    constraint fk_codigo_composicao_produto_composicao foreign key(codigo_composicao) references produto(codigo_produto)
);

create table anuncio(
    codigo_anuncio serial not null primary key,
    codigo_empresa int not null,
    codigo_plataforma int not null,
    sku_anuncio varchar(50),
    mlb_anuncio varchar(20),
    mlbu_anuncio varchar(20),
    titulo_anuncio text,
    preco_venda numeric(10,2),
    estoque_atual int,
    quantidade_venda int,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_alteracao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    condicao_produto varchar(5),
    link_produto text,
    forma_envio varchar(20),

    constraint fk_codigo_empresa_anuncio foreign key(codigo_empresa) references empresa(codigo_empresa),
    constraint fk_codigo_plataforma_anuncio foreign key(codigo_plataforma) references plataforma(codigo_plataforma)
);

create table foto_anuncio(
    codigo_foto_anuncio serial not null primary key,
    codigo_anuncio int not null,
    foto_anuncio text not null,
    constraint fk_codigo_anuncio_foto_anuncio foreign key (codigo_anuncio) references anuncio(codigo_anuncio)
);

create table z_log(
id_z serial not null primary key,
log text,
data_log TIMESTAMP DEFAULT NOW()
);

CREATE OR REPLACE FUNCTION atualizar_data_alteracao_plataforma()
RETURNS TRIGGER AS $$
BEGIN
    NEW.ult_atualizacao = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

create table plataforma(
    codigo_plataforma serial not null primary key,
    codigo_empresa int not null, constraint fk_codigo_empresa_plataforma foreign key(codigo_empresa) references empresa(codigo_empresa),
    nome_plataforma varchar(50),
    cnpj_plataforma varchar(18),
    access_token text,
    refresh_token text,
    ult_atualizacao TIMESTAMP DEFAULT NOW(),
    validade_token TIMESTAMP DEFAULT NOW()
);

CREATE TRIGGER trigger_atualizar_data
BEFORE UPDATE ON plataforma
FOR EACH ROW
EXECUTE FUNCTION atualizar_data_alteracao_plataforma();

alter table plataforma add column atualiza_anuncios boolean;
update plataforma set atualiza_anuncios = false;
alter table plataforma add column seller_id int;
alter table plataforma add column client_id text;
alter table plataforma add column client_secret text;

create table anuncio_mlb_sincronizar(
codigo_anuncio_mlb_sincronizar serial not null primary key,
codigo_plataforma int not null, constraint fk_codigo_plataforma_anuncio_mlb_sincronizar foreign key(codigo_plataforma) references plataforma(codigo_plataforma),
mlb_anuncio varchar(15) not null,
data_cadastro timestamp default now(),
data_sincronizacao timestamp default now(),
ult_atualizacao timestamp default now(),
status_sincronizacao boolean default false
);

create trigger trigger_atualiza_ult_atualizacao_anuncios_mlb_sincronizar before update on anuncio_mlb_sincronizar for each row execute function atualizar_data_alteracao_plataforma();
