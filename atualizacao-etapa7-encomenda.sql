-- CargoTech, etapa 7: ampliar tipos da encomenda em banco já existente.
-- Execute uma vez no banco em uso (a demo/local só muda depois de rodar isto).
ALTER TABLE encomenda
    MODIFY peso decimal(8,2),
    MODIFY valorDeclarado decimal(10,2),
    MODIFY situacao varchar(20);
