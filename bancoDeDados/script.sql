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
descricao_categoria_produto varchar(20),
status_categoria_produto bool,
data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
constraint fk_codigo_empresa_categoria_produto foreign key(codigo_empresa) references empresa(codigo_empresa)
);