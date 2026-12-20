--
-- Add the Notes image upload path, used for images embedded in Device/Cabinet/
-- Device Template Notes fields (now Markdown). INSERT IGNORE so this is safe
-- to re-run and won't clobber a value someone already has if this script runs
-- more than once.
--

INSERT IGNORE INTO fac_Config (Parameter, Value, UnitOfMeasure, ValType, DefaultVal)
	VALUES ("notespath", "assets/notes/", "string", "string", "assets/notes/");

UPDATE fac_Config set Value="26.02" WHERE Parameter="Version";
