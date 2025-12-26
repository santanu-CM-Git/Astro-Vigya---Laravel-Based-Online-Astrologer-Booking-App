    DROP VIEW IF EXISTS astrovigya.astroSpecializationView;

    CREATE VIEW astrovigya.astroSpecializationView AS SELECT

      user.id user_id,
      user.role,
      user.full_name,
      user.display_name,

      astrologerSpe.user_id astrologer_specialization_user_id,
      astrologerSpe.specialization_id,

      spe.specializations_name,
      spe.status

      FROM  astrovigya.astrologer_specializations  AS astrologerSpe 
      LEFT OUTER JOIN astrovigya.users  AS user ON astrologerSpe.user_id = user.id
      LEFT OUTER JOIN astrovigya.specializations  AS spe ON astrologerSpe.specialization_id = spe.id